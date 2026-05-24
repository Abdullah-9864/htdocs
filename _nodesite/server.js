const http = require('http');

const server = http.createServer((req, res) => {

    res.writeHead(200, { 'Content-Type': 'text/html' });

    if(req.url == '/' && req.method == 'GET') {
        res.end('<h1>Home Page</h1><a href="/login">Login</a>');
    }

    else if(req.url == '/login' && req.method == 'GET') {
        res.end(`
            <h1>Login Page</h1>
            <form method="POST" action="/login">
                <input type="text" name="username" placeholder="Username"><br><br>
                <input type="password" name="password" placeholder="Password"><br><br>
                <button type="submit">Login</button>
            </form>
        `);
    }

    else if(req.url == '/login' && req.method == 'POST') {
        let body = '';
        req.on('data', chunk => {
            body += chunk.toString();  // collecting form data manually!
        });
        req.on('end', () => {
            console.log(body);  // username=abdullah&password=1234
            res.end('<h1>Form submitted!</h1>');
        });
    }

    else {
        res.end('<h1>404 - Page Not Found</h1>');
    }

});

server.listen(3000, () => {
    console.log('Server running on http://localhost:3000');
});