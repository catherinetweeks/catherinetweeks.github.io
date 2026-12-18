const canvas = document.getElementById('drawingCanvas');
const ctx = canvas.getContext('2d');

// brush stroke features
ctx.strokeStyle = '#000000';
ctx.lineWidth = 4;
ctx.lineCap = 'round';
ctx.lineJoin = 'round';

let isDrawing = false;

// start drawing
canvas.addEventListener('mousedown', (e) => {
    isDrawing = true;
    ctx.beginPath();
    ctx.moveTo(e.offsetX, e.offsetY);
});

// keep drawing as mouse moves
canvas.addEventListener('mousemove', (e) => {
    if (!isDrawing) return;
    ctx.lineTo(e.offsetX, e.offsetY);
    ctx.stroke();
});

// listen to mouseup or when mouse leaves div to stop drawing
canvas.addEventListener('mouseup', () => isDrawing = false);
canvas.addEventListener('mouseleave', () => isDrawing = false);

// clear canvas
document.getElementById('clearBtn').addEventListener('click', () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
});

// save drawing to user folder
document.getElementById('saveBtn').addEventListener('click', () => {
    // convert the canvas drawing into a PNG image
    const imageData = canvas.toDataURL('image/png');
    // put the image data into our hidden form input
    document.getElementById('imageInput').value = imageData;
    // submit the form to our PHP file
    document.getElementById('saveForm').submit();

});