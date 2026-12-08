const canvas = document.getElementById('drawingCanvas');
const ctx = canvas.getContext('2d');

// Basic black line setup
ctx.strokeStyle = '#000000';
ctx.lineWidth = 4;
ctx.lineCap = 'round';
ctx.lineJoin = 'round';

let isDrawing = false;

// Start drawing
canvas.addEventListener('mousedown', (e) => {
    isDrawing = true;
    ctx.beginPath();
    ctx.moveTo(e.offsetX, e.offsetY);
});

// Draw line as mouse moves
canvas.addEventListener('mousemove', (e) => {
    if (!isDrawing) return;
    ctx.lineTo(e.offsetX, e.offsetY);
    ctx.stroke();
});

// Stop drawing
canvas.addEventListener('mouseup', () => isDrawing = false);
canvas.addEventListener('mouseleave', () => isDrawing = false);

// Clear canvas
document.getElementById('clearBtn').addEventListener('click', () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
});

// Save drawing to PHP backend
document.getElementById('saveBtn').addEventListener('click', () => {
    const imageData = canvas.toDataURL('image/png');

    fetch('./php/saveDrawing.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ image: imageData })
    })
    .then(response => response.text())
    .then(result => {
        window.location.href = './main.html.php'; // Return to gallery after saving
    });
});