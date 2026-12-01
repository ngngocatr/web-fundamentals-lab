const form = document.querySelector('#request-form');

function formatResponseHeaders(headers) {
    const lines = [];
    headers.forEach((value, name) => lines.push(`${name}: ${value}`));
    return lines.join('\n');
}

function buildRawRequest(method, url, body) {
    const lines = [
        `${method} ${url} HTTP/1.1`,
        'Host: localhost:8080',
        'Accept: */*',
        'Cookie: [browser-managed session cookie]',
    ];

    if (body !== null) {
        lines.push('Content-Type: application/json');
        lines.push(`Content-Length: ${new TextEncoder().encode(body).length}`);
    }

    lines.push('', ...(body === null ? [] : [body]));
    return lines.join('\n');
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const method = document.querySelector('#method').value;
    const path = document.querySelector('#path').value;
    const bodyText = document.querySelector('#body').value.trim();
    const url = `/api.php?path=${path}`;
    const body = ['GET', 'DELETE'].includes(method) ? null : bodyText;

    document.querySelector('#request-view').textContent = buildRawRequest(method, url, body);
    document.querySelector('#response-view').textContent = 'Đang gửi...';

    try {
        const response = await fetch(url, {
            method,
            ...(body === null ? {} : { headers: { 'Content-Type': 'application/json' }, body }),
        });
        const text = await response.text();
        let output;
        try {
            output = JSON.stringify(JSON.parse(text), null, 2);
        } catch {
            output = text;
        }
        const statusLine = `HTTP/1.1 ${response.status} ${response.statusText}`;
        const headers = formatResponseHeaders(response.headers);
        document.querySelector('#response-view').textContent = `${statusLine}\n${headers}\n\n${output}`;
    } catch (error) {
        document.querySelector('#response-view').textContent = `Request lỗi: ${error.message}`;
    }
});
