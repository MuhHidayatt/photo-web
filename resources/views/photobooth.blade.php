<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Self Photo</title>
  <meta name="viewport" content="width=device-width, initial-scale=-1.1">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f7f7f7;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 30px;
      gap: 30px;
    }

    .main-content {
      display: flex;
      flex-direction: row;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
      width: 100%;
    }

    .video-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
      max-width: 640px;
      flex: 1;
    }

    video {
      width: 100%;
      max-width: 640px;
      height: 360px;
      border-radius: 20px;
      border: 4px solid #3b3b3b;
      object-fit: cover;
      transform: scaleX(-1); /* Mirror the video stream */
    }

    .video-container button {
      padding: 12px 24px;
      font-size: 18px;
      background-color:rgb(79, 186, 221);
      border: none;
      color: white;
      border-radius: 50px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .video-container button:hover {
      background-color: #ADD8E6;
      transform: scale(1.1);
    }

    .controls {
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-top: 10px;
      width: 100%;
      max-width: 400px;
    }

    .control-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .controls label {
      font-weight: bold;
      color: #333;
      font-size: 15px;
    }

    .controls select {
      padding: 10px 14px;
      font-size: 16px;
      border-radius: 12px;
      border: 2px solid #6200EA;
      background-color: #F3EFFF;
      color: #333;
    }

    .controls select:hover {
      background-color: #E9DFFF;
    }

    .download-btn {
      margin-top: 6px;
      padding: 12px 20px;
      font-size: 18px;
      background-color: #6200EA;
      border: none;
      color: white;
      border-radius: 12px;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .download-btn:hover {
      background-color: #4B00B5;
      transform: scale(1.03);
    }

    .strip-frame {
      width: 320px;
      padding: 20px;
      background: linear-gradient(135deg, #FF4081, #6200EA);
      border-radius: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .strip-frame img {
      width: 280px;
      height: 180px;
      border-radius: 12px;
      object-fit: cover;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    #dateLabel {
      font-size: 14px;
      font-weight: bold;
      color: #fff;
      background: rgba(0, 0, 0, 0.5);
      padding: 6px 12px;
      border-radius: 8px;
    }

    @media (max-width: 768px) {
      .main-content {
        flex-direction: column;
        align-items: center;
      }

      .strip-frame {
        width: 100%;
        max-width: 320px;
      }

      .controls {
        max-width: 100%;
      }

      .video-container {
        width: 100%;
      }

      video {
        width: 100%;
        height: auto;
      }
    }
  </style>
</head>
<body>

  <div class="main-content">
    <div class="video-container">
      <video id="video" autoplay playsinline></video>
      <button onclick="takePhoto()">📸 Ambil Foto</button>

      <!-- Kontrol pindah ke bawah tombol -->
      <div class="controls">
        <div class="control-group">
          <label for="frameColor">🎨 Warna Frame:</label>
          <select id="frameColor" onchange="changeFrameColor(this.value)">
            <option value="pink">Pink</option>
            <option value="lightblue">Light Blue</option>
            <option value="lavender">Lavender</option>
            <option value="lightyellow">Light Yellow</option>
          </select>
        </div>

        <div class="control-group">
          <label for="filter">🎞️ Filter:</label>
          <select id="filter" onchange="changeFilter(this.value)">
            <option value="none">Normal</option>
            <option value="grayscale(100%)">Black & White</option>
            <option value="sepia(100%)">Sepia</option>
            <option value="contrast(150%)">High Contrast</option>
          </select>
        </div>

        <button class="download-btn" onclick="downloadStrip()">⬇️ Download Foto</button>
      </div>
    </div>

    <div id="strip" class="strip-frame">
      <div id="dateLabel"></div>
    </div>
  </div>

  <canvas id="canvas" width="640" height="450" style="display: none;"></canvas>

  <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

  <script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const strip = document.getElementById('strip');
    const dateLabel = document.getElementById('dateLabel');
    let currentFilter = 'none';

    // Aktifkan kamera
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
      .then(stream => {
        video.srcObject = stream;
      })
      .catch(err => {
        alert("Tidak bisa akses kamera: " + err.message);
      });

    function takePhoto() {
      ctx.filter = currentFilter;

      // Flip the video feed back when drawing to the canvas
      ctx.save(); // Save the current state of the canvas
      ctx.scale(-1, 1); // Flip horizontally
      ctx.drawImage(video, -canvas.width, 0, canvas.width, canvas.height); // Draw the flipped video
      ctx.restore(); // Restore the original canvas state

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
      switch (color) {
        case 'pink':
          strip.style.background = 'linear-gradient(135deg, #FF4081, #6200EA)';
          break;
        case 'lightblue':
          strip.style.background = 'linear-gradient(135deg, #ADD8E6, #0000FF)';
          break;
        case 'lavender':
          strip.style.background = 'linear-gradient(135deg, #E6E6FA, #D8BFD8)';
          break;
        case 'lightyellow':
          strip.style.background = 'linear-gradient(135deg, #FFFFE0, #FFD700)';
          break;
        default:
          strip.style.background = 'linear-gradient(135deg, #FF4081, #6200EA)';
      }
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
  </script>

</body>
</html>
