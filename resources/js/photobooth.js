const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const ctx = canvas.getContext('2d');
const strip = document.getElementById('strip');
const dateLabel = document.getElementById('dateLabel');
let currentFilter = 'none';

navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
  .then(stream => {
    video.srcObject = stream;
  })
  .catch(err => {
    alert("Tidak bisa akses kamera: " + err.message);
  });

function takePhoto() {
  ctx.filter = currentFilter;
  ctx.save();
  ctx.scale(-1, 1);
  ctx.drawImage(video, -canvas.width, 0, canvas.width, canvas.height);
  ctx.restore();

  const dataUrl = canvas.toDataURL();
  const img = document.createElement('img');
  img.src = dataUrl;

  if (strip.children.length >= 4) {
    while (strip.children.length > 1) strip.removeChild(strip.children[0]);
  }

  strip.insertBefore(img, dateLabel);

  const now = new Date();
  const formatted = now.toLocaleDateString('en-US');
  dateLabel.textContent = formatted;
}

function changeFrameColor(color) {
  const colors = {
    pink: 'linear-gradient(135deg, #FF4081, #6200EA)',
    lightblue: 'linear-gradient(135deg, #ADD8E6, #0000FF)',
    lavender: 'linear-gradient(135deg, #E6E6FA, #D8BFD8)',
    lightyellow: 'linear-gradient(135deg, #FFFFE0, #FFD700)',
  };
  strip.style.background = colors[color] || colors.pink;
}

function changeFilter(filterValue) {
  currentFilter = filterValue;
  video.style.filter = filterValue;
}

function downloadStrip() {
  html2canvas(strip).then(canvas => {
    const link = document.createElement('a');
    link.download = 'photostrip.png';
    link.href = canvas.toDataURL();
    link.click();
  });
}
