import com.sun.net.httpserver.*;
import java.net.InetSocketAddress;
import java.nio.charset.StandardCharsets;
import java.nio.file.*;
import java.time.Instant;
import java.util.Map;
import java.util.concurrent.*;
import java.util.concurrent.atomic.AtomicInteger;

public class Honeypot {
    static final Map<String, AtomicInteger> hits = new ConcurrentHashMap<>();
    static final Map<String, AtomicInteger> loginTries = new ConcurrentHashMap<>();
    static final Path LOG = Paths.get("honeypot.log");

    // Tout est FAUX : ne mets jamais de vraies données ici
    static final String FAKE_ENV =
        "APP_ENV=production\nDB_HOST=10.0.0.12\nDB_USER=admin\nDB_PASS=Winter2026!\nAPI_KEY=sk_live_FAKE000000000000\n";
    static final String FAKE_USERS =
        "[{\"id\":1,\"email\":\"admin@corp.local\",\"role\":\"admin\"},"
      + "{\"id\":2,\"email\":\"j.martin@corp.local\",\"role\":\"user\"},"
      + "{\"id\":3,\"email\":\"s.diallo@corp.local\",\"role\":\"user\"}]";
    static final String LOGIN_FORM =
        "<!DOCTYPE html><html><head><title>Connexion</title></head><body><h2>Connexion</h2>%s"
      + "<form method='POST'><input type='email' name='email' placeholder='Email'>"
      + "<input type='password' name='password' placeholder='Password'>"
      + "<button type='submit'>Login</button></form></body></html>";

    public static void main(String[] args) throws Exception {
        HttpServer s = HttpServer.create(new InetSocketAddress(8081), 0);
        s.setExecutor(Executors.newFixedThreadPool(50)); // le tarpit bloque des threads
        s.createContext("/", Honeypot::handle);
        s.start();
        System.out.println("Honeypot sur :8081");
    }

    static void handle(HttpExchange ex) {
        try {
            String ip = ex.getRemoteAddress().getAddress().getHostAddress();
            String method = ex.getRequestMethod();
            String path = ex.getRequestURI().getPath();
            String ua = ex.getRequestHeaders().getFirst("User-Agent");
            String body = new String(ex.getRequestBody().readAllBytes(), StandardCharsets.UTF_8);
            int n = hits.computeIfAbsent(ip, k -> new AtomicInteger()).incrementAndGet();

            log(ip, method, path, ua, body, n);
            Thread.sleep(Math.min(n * 200L, 3000)); // tarpit progressif

            String p = path.toLowerCase();

            if (p.contains(".env")) {
                send(ex, 200, "text/plain", FAKE_ENV);
            } else if (p.contains("login") || p.contains("phpmyadmin")) {
                if (method.equals("POST")) {
                    int t = loginTries.computeIfAbsent(ip, k -> new AtomicInteger()).incrementAndGet();
                    if (t >= 3) { // faux succès après 3 essais pour garder l'attaquant occupé
                        ex.getResponseHeaders().add("Location", "/dashboard.php");
                        send(ex, 302, "text/plain", "");
                    } else {
                        send(ex, 200, "text/html", String.format(LOGIN_FORM, "<p>Email or password are not valid.</p>"));
                    }
                } else {
                    send(ex, 200, "text/html", String.format(LOGIN_FORM, ""));
                }
            } else if (p.contains("dashboard") || p.contains("admin") || p.contains("users") || p.contains("api")) {
                send(ex, 200, "application/json", FAKE_USERS);
            } else {
                send(ex, 404, "text/plain", "Not found");
            }
        } catch (Exception e) {
            ex.close();
        }
    }

    static void send(HttpExchange ex, int code, String type, String body) throws Exception {
        byte[] out = body.getBytes(StandardCharsets.UTF_8);
        ex.getResponseHeaders().add("Content-Type", type);
        ex.sendResponseHeaders(code, out.length == 0 ? -1 : out.length);
        if (out.length > 0) ex.getResponseBody().write(out);
        ex.close();
    }

    static String esc(String s) {
        return s == null ? "" : s.replace("\\", "\\\\").replace("\"", "\\\"").replace("\n", " ").replace("\r", " ");
    }

    static synchronized void log(String ip, String m, String p, String ua, String body, int n) {
        try {
            String line = String.format(
                "{\"ts\":\"%s\",\"ip\":\"%s\",\"method\":\"%s\",\"path\":\"%s\",\"ua\":\"%s\",\"body\":\"%s\",\"hits\":%d}%n",
                Instant.now(), ip, m, esc(p), esc(ua), esc(body), n);
            Files.writeString(LOG, line, StandardOpenOption.CREATE, StandardOpenOption.APPEND);
        } catch (Exception ignored) {}
    }
}