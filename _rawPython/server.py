import http.server
import socketserver

PORT = 4000

class MyHandler(http.server.BaseHTTPRequestHandler):

    def do_GET(self):

        self.send_response(200)
        self.send_header('Content-type', 'text/html')
        self.end_headers()

        if self.path == '/':
            self.wfile.write(b'''
                <h1>Home Page</h1>
                <a href="/login">Login</a>
            ''')

        elif self.path == '/login':
            self.wfile.write(b'''
                <h1>Login Page</h1>
                <form method="POST" action="/login">
                    <input type="text" name="username" placeholder="Username"><br><br>
                    <input type="password" name="password" placeholder="Password"><br><br>
                    <button type="submit">Login</button>
                </form>
            ''')

        elif self.path == '/dashboard':
            self.wfile.write(b'''
                <h1>Dashboard</h1>
                <a href="/">Home</a>
            ''')

        else:
            self.wfile.write(b'<h1>404 - Not Found</h1>')

    def do_POST(self):

        # reading form data manually - very painful!
        content_length = int(self.headers['Content-Length'])
        post_data = self.rfile.read(content_length)
        print('Form data:', post_data)

        self.send_response(302)
        self.send_header('Location', '/dashboard')
        self.end_headers()

with socketserver.TCPServer(("", PORT), MyHandler) as httpd:
    print(f'Server running on http://localhost:{PORT}')
    httpd.serve_forever()