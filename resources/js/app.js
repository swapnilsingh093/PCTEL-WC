import './bootstrap';
window.onload = function() {
    fetch('/test', {
        method: 'GET', // or 'POST' depending on your API
        headers: {
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json()) // if your API returns JSON
    .then(data => {
        console.log('Response from /test:', data);
    })
    .catch(error => {
        console.error('Error:', error);
    });
};
