<?php include 'partials/header.php'; ?>

<div class="page-header">
  <h1>📷 AI Camera</h1>
  <p>Smart auto-capture with face detection - Perfect for mobile</p>
</div>

<div class="camera-container">
  <!-- Camera Access Info Banner -->
  <div id="cameraInfoBanner" class="camera-info-banner" style="display: none;">
    <div class="info-banner-content">
      <i class="bi bi-info-circle"></i>
      <div class="info-text">
        <strong>Camera Access Notice</strong>
        <p id="cameraInfoText">Camera requires HTTPS or localhost. Please ensure you're accessing the site securely.</p>
      </div>
      <button class="info-close" onclick="document.getElementById('cameraInfoBanner').style.display='none'">
        <i class="bi bi-x"></i>
      </button>
    </div>
  </div>

  <!-- AI Auto-Capture Settings -->
  <div class="ai-settings-panel">
    <div class="settings-card">
      <h3><i class="bi bi-robot"></i> AI Auto-Capture Settings</h3>
      <div class="settings-grid">
        <div class="setting-item">
          <label class="switch">
            <input type="checkbox" id="autoCaptureToggle">
            <span class="slider"></span>
          </label>
          <span class="setting-label">Enable Auto-Capture</span>
        </div>
        <div class="setting-item">
          <label>Detection Mode:</label>
          <select id="detectionMode" class="form-control">
            <option value="face">Face Detection</option>
            <option value="motion">Motion Detection</option>
            <option value="smile">Smile Detection</option>
            <option value="timer">Timer Mode</option>
          </select>
        </div>
        <div class="setting-item">
          <label>Auto-Capture Interval (seconds):</label>
          <input type="number" id="captureInterval" class="form-control" value="3" min="1" max="10">
        </div>
        <div class="setting-item">
          <label>Timer Countdown (seconds):</label>
          <input type="number" id="timerCountdown" class="form-control" value="3" min="1" max="10">
        </div>
      </div>
      <div id="aiStatus" class="ai-status">
        <span id="statusText">AI Detection: Inactive</span>
        <div class="status-indicator"></div>
      </div>
    </div>
  </div>

  <div class="camera-wrapper">
    <!-- Camera Preview -->
    <div class="camera-preview-section">
      <div class="video-container">
        <video id="video" autoplay playsinline muted></video>
        <canvas id="canvas" style="display: none;"></canvas>
        <canvas id="detectionCanvas"></canvas>
        
        <!-- Countdown Overlay -->
        <div id="countdownOverlay" class="countdown-overlay" style="display: none;">
          <div class="countdown-number" id="countdownNumber">3</div>
        </div>

        <!-- Face Detection Overlay -->
        <div id="faceDetectionOverlay" class="detection-overlay" style="display: none;">
          <div class="detection-box"></div>
          <div class="detection-label">Face Detected ✓</div>
        </div>
      </div>
      
      <!-- Mobile-Friendly Controls -->
      <div class="camera-controls">
        <button id="startCamera" class="btn btn-primary btn-lg mobile-btn">
          <i class="bi bi-camera-video"></i> 
          <span class="btn-text">Start Camera</span>
        </button>
        <button id="captureBtn" class="btn btn-success btn-lg mobile-btn" style="display: none;">
          <i class="bi bi-camera-fill"></i> 
          <span class="btn-text">Capture</span>
        </button>
        <button id="stopCamera" class="btn btn-danger btn-lg mobile-btn" style="display: none;">
          <i class="bi bi-stop-circle"></i> 
          <span class="btn-text">Stop</span>
        </button>
        <button id="retakeBtn" class="btn btn-warning btn-lg mobile-btn" style="display: none;">
          <i class="bi bi-arrow-counterclockwise"></i> 
          <span class="btn-text">Retake</span>
        </button>
      </div>

      <!-- Capture Stats -->
      <div id="captureStats" class="capture-stats" style="display: none;">
        <div class="stat-item">
          <i class="bi bi-camera"></i>
          <span id="totalCaptures">0</span>
          <small>Captures</small>
        </div>
        <div class="stat-item">
          <i class="bi bi-clock"></i>
          <span id="sessionTime">00:00</span>
          <small>Session</small>
        </div>
      </div>
    </div>

    <!-- Captured Image Preview -->
    <div class="captured-preview-section" id="capturedPreview" style="display: none;">
      <h3>Latest Capture</h3>
      <div class="captured-image-wrapper">
        <img id="capturedImage" alt="Captured photo">
      </div>
      <div class="image-actions">
        <button id="downloadBtn" class="btn btn-primary mobile-btn">
          <i class="bi bi-download"></i> 
          <span class="btn-text">Download</span>
        </button>
        <button id="saveToGalleryBtn" class="btn btn-success mobile-btn">
          <i class="bi bi-save"></i> 
          <span class="btn-text">Save</span>
        </button>
        <button id="newPhotoBtn" class="btn btn-outline-light mobile-btn">
          <i class="bi bi-camera"></i> 
          <span class="btn-text">New Photo</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Gallery Section -->
  <div class="gallery-section">
    <div class="gallery-header">
      <h2><i class="bi bi-images"></i> Your Photo Gallery</h2>
      <button id="clearGalleryBtn" class="btn btn-sm btn-danger">
        <i class="bi bi-trash"></i> Clear All
      </button>
    </div>
    <div id="gallery" class="gallery-grid">
      <p class="text-muted">No photos captured yet. Start taking photos to see them here!</p>
    </div>
  </div>
</div>

<style>
.camera-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
  background: var(--dark-bg);
}

/* AI Settings Panel */
.ai-settings-panel {
  margin-bottom: 30px;
}

.settings-card {
  background: var(--dark-bg-light);
  border-radius: 20px;
  padding: 30px;
  border: 1px solid var(--dark-bg-lighter);
  box-shadow: var(--shadow-lg);
}

.settings-card h3 {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  margin-bottom: 25px;
  color: var(--text-primary);
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.settings-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-bottom: 20px;
}

.setting-item {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.setting-item label:not(.switch) {
  color: var(--text-secondary);
  font-weight: 500;
  font-size: 0.9rem;
}

/* Toggle Switch */
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 26px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: var(--dark-bg-lighter);
  transition: 0.4s;
  border-radius: 26px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  transition: 0.4s;
  border-radius: 50%;
}

input:checked + .slider {
  background: var(--gradient-primary);
}

input:checked + .slider:before {
  transform: translateX(24px);
}

.setting-label {
  color: var(--text-secondary);
  font-size: 0.9rem;
  margin-left: 10px;
}

.setting-item {
  flex-direction: row;
  align-items: center;
}

/* AI Status */
.ai-status {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 15px;
  background: var(--dark-bg-lighter);
  border-radius: 12px;
  margin-top: 20px;
}

#statusText {
  color: var(--text-secondary);
  font-weight: 500;
}

.status-indicator {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #dc3545;
  animation: pulse 2s infinite;
}

.status-indicator.active {
  background: #28a745;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.camera-wrapper {
  background: var(--dark-bg-light);
  border-radius: 20px;
  padding: 30px;
  margin-bottom: 40px;
  border: 1px solid var(--dark-bg-lighter);
  box-shadow: var(--shadow-lg);
}

.camera-preview-section {
  text-align: center;
}

.video-container {
  position: relative;
  display: inline-block;
  margin-bottom: 25px;
  border-radius: 16px;
  overflow: hidden;
  background: #000;
}

#video {
  width: 100%;
  max-width: 640px;
  height: auto;
  display: block;
  transform: scaleX(-1); /* Mirror for selfie mode */
}

#detectionCanvas {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
}

.countdown-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10;
}

.countdown-number {
  font-size: 120px;
  font-weight: 800;
  color: #fff;
  text-shadow: 0 0 20px rgba(99, 102, 241, 0.8);
  animation: countdownPulse 1s ease-out;
}

@keyframes countdownPulse {
  0% { transform: scale(0.5); opacity: 0; }
  50% { transform: scale(1.2); }
  100% { transform: scale(1); opacity: 1; }
}

.detection-overlay {
  position: absolute;
  top: 20px;
  left: 20px;
  z-index: 5;
}

.detection-box {
  width: 200px;
  height: 200px;
  border: 3px solid #28a745;
  border-radius: 12px;
  box-shadow: 0 0 20px rgba(40, 167, 69, 0.5);
  animation: detectionPulse 2s infinite;
}

@keyframes detectionPulse {
  0%, 100% { border-color: #28a745; }
  50% { border-color: #20c997; }
}

.detection-label {
  position: absolute;
  top: -30px;
  left: 0;
  background: rgba(40, 167, 69, 0.9);
  color: white;
  padding: 5px 15px;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
}

.camera-controls {
  display: flex;
  gap: 15px;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 25px;
}

.mobile-btn {
  min-width: 140px;
  padding: 16px 28px;
  font-size: 1rem;
  font-weight: 600;
  border-radius: 12px;
  touch-action: manipulation;
  -webkit-tap-highlight-color: transparent;
}

.mobile-btn i {
  margin-right: 8px;
  font-size: 1.2rem;
}

.capture-stats {
  display: flex;
  gap: 30px;
  justify-content: center;
  margin-top: 20px;
  padding: 20px;
  background: var(--dark-bg-lighter);
  border-radius: 12px;
}

.stat-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 5px;
}

.stat-item i {
  font-size: 1.5rem;
  color: var(--primary-color);
}

.stat-item span {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--text-primary);
}

.stat-item small {
  color: var(--text-muted);
  font-size: 0.85rem;
}

.captured-preview-section {
  text-align: center;
  padding: 30px;
  background: var(--dark-bg-lighter);
  border-radius: 16px;
  margin-top: 30px;
}

.captured-preview-section h3 {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  margin-bottom: 20px;
  color: var(--text-primary);
}

.captured-image-wrapper {
  margin-bottom: 25px;
}

#capturedImage {
  max-width: 100%;
  max-height: 500px;
  border-radius: 12px;
  box-shadow: var(--shadow-xl);
  border: 2px solid var(--primary-color);
}

.image-actions {
  display: flex;
  gap: 15px;
  justify-content: center;
  flex-wrap: wrap;
}

.gallery-section {
  background: var(--dark-bg-light);
  border-radius: 20px;
  padding: 40px;
  border: 1px solid var(--dark-bg-lighter);
  box-shadow: var(--shadow-lg);
}

.gallery-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
  flex-wrap: wrap;
  gap: 15px;
}

.gallery-section h2 {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  color: var(--text-primary);
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin: 0;
}

.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
}

.gallery-item {
  position: relative;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: var(--shadow-md);
  transition: all 0.3s ease;
  border: 2px solid var(--dark-bg-lighter);
  background: var(--dark-bg-lighter);
}

.gallery-item:hover {
  transform: translateY(-5px);
  box-shadow: var(--shadow-xl);
  border-color: var(--primary-color);
}

.gallery-item img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  display: block;
}

.gallery-item-actions {
  position: absolute;
  top: 10px;
  right: 10px;
  display: flex;
  gap: 8px;
}

.gallery-item-actions .btn {
  padding: 8px 12px;
  font-size: 0.85rem;
  border-radius: 8px;
}

.gallery-item-info {
  padding: 12px;
  color: var(--text-secondary);
  font-size: 0.85rem;
}

/* Mobile Optimizations */
@media (max-width: 768px) {
  .camera-container {
    padding: 15px;
  }

  .settings-grid {
    grid-template-columns: 1fr;
  }

  .camera-wrapper {
    padding: 20px 15px;
  }

  #video {
    max-width: 100%;
    width: 100%;
  }

  .camera-controls {
    flex-direction: column;
  }

  .mobile-btn {
    width: 100%;
    padding: 18px 28px;
    font-size: 1.1rem;
  }

  .btn-text {
    display: inline;
  }

  .image-actions {
    flex-direction: column;
  }

  .image-actions .btn {
    width: 100%;
  }

  .gallery-grid {
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 15px;
  }

  .countdown-number {
    font-size: 80px;
  }

  .gallery-header {
    flex-direction: column;
    align-items: flex-start;
  }
}

@media (max-width: 480px) {
  .mobile-btn .btn-text {
    display: none;
  }

  .mobile-btn {
    min-width: auto;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .mobile-btn i {
    margin: 0;
    font-size: 1.5rem;
  }

  .countdown-number {
    font-size: 60px;
  }
}

/* Loading Spinner */
.loading-spinner {
  border: 3px solid var(--dark-bg-lighter);
  border-top: 3px solid var(--primary-color);
  border-radius: 50%;
  width: 30px;
  height: 30px;
  animation: spin 1s linear infinite;
  display: inline-block;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Camera Info Banner */
.camera-info-banner {
  background: rgba(99, 102, 241, 0.1);
  border: 1px solid var(--primary-color);
  border-radius: 12px;
  padding: 15px 20px;
  margin-bottom: 20px;
  animation: slideDown 0.3s ease;
}

.info-banner-content {
  display: flex;
  align-items: center;
  gap: 15px;
}

.info-banner-content i {
  font-size: 1.5rem;
  color: var(--primary-color);
  flex-shrink: 0;
}

.info-text {
  flex: 1;
}

.info-text strong {
  display: block;
  color: var(--text-primary);
  margin-bottom: 5px;
  font-size: 1rem;
}

.info-text p {
  margin: 0;
  color: var(--text-secondary);
  font-size: 0.9rem;
  line-height: 1.5;
}

.info-close {
  background: transparent;
  border: none;
  color: var(--text-secondary);
  font-size: 1.2rem;
  cursor: pointer;
  padding: 5px;
  border-radius: 50%;
  transition: all 0.3s ease;
  flex-shrink: 0;
}

.info-close:hover {
  background: var(--dark-bg-lighter);
  color: var(--text-primary);
}
</style>

<!-- TensorFlow.js for Face Detection -->
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
<script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/blazeface"></script>

<script>
let stream = null;
let capturedImageData = null;
let autoCaptureEnabled = false;
let detectionMode = 'face';
let captureInterval = 3000;
let timerCountdown = 3;
let captureIntervalId = null;
let timerIntervalId = null;
let model = null;
let totalCaptures = 0;
let sessionStartTime = null;
let sessionTimer = null;
let lastFrame = null;
let isProcessing = false;

// DOM Elements
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const detectionCanvas = document.getElementById('detectionCanvas');
const startBtn = document.getElementById('startCamera');
const captureBtn = document.getElementById('captureBtn');
const stopBtn = document.getElementById('stopCamera');
const retakeBtn = document.getElementById('retakeBtn');
const capturedImage = document.getElementById('capturedImage');
const capturedPreview = document.getElementById('capturedPreview');
const downloadBtn = document.getElementById('downloadBtn');
const saveToGalleryBtn = document.getElementById('saveToGalleryBtn');
const newPhotoBtn = document.getElementById('newPhotoBtn');
const gallery = document.getElementById('gallery');
const autoCaptureToggle = document.getElementById('autoCaptureToggle');
const detectionModeSelect = document.getElementById('detectionMode');
const captureIntervalInput = document.getElementById('captureInterval');
const timerCountdownInput = document.getElementById('timerCountdown');
const statusText = document.getElementById('statusText');
const statusIndicator = document.querySelector('.status-indicator');
const countdownOverlay = document.getElementById('countdownOverlay');
const countdownNumber = document.getElementById('countdownNumber');
const faceDetectionOverlay = document.getElementById('faceDetectionOverlay');
const totalCapturesEl = document.getElementById('totalCaptures');
const sessionTimeEl = document.getElementById('sessionTime');
const captureStats = document.getElementById('captureStats');
const clearGalleryBtn = document.getElementById('clearGalleryBtn');

// Check camera availability on load
function checkCameraAvailability() {
  const isLocalhost = window.location.hostname === 'localhost' || 
                      window.location.hostname === '127.0.0.1' ||
                      window.location.hostname === '';
  const isHTTPS = window.location.protocol === 'https:';
  
  const hasMediaDevices = navigator.mediaDevices && navigator.mediaDevices.getUserMedia;
  const hasLegacySupport = navigator.getUserMedia || navigator.webkitGetUserMedia || 
                           navigator.mozGetUserMedia || navigator.msGetUserMedia;
  
  if (!hasMediaDevices && !hasLegacySupport) {
    const banner = document.getElementById('cameraInfoBanner');
    const infoText = document.getElementById('cameraInfoText');
    if (banner && infoText) {
      infoText.textContent = 'Camera is not supported in this browser. Please use Chrome, Firefox, or Safari.';
      banner.style.display = 'block';
    }
  } else if (!isHTTPS && !isLocalhost) {
    const banner = document.getElementById('cameraInfoBanner');
    const infoText = document.getElementById('cameraInfoText');
    if (banner && infoText) {
      infoText.innerHTML = 'Camera access requires HTTPS. For production, use HTTPS. For testing, use <strong>localhost</strong> or <strong>127.0.0.1</strong>.';
      banner.style.display = 'block';
    }
  }
}

// Initialize
window.addEventListener('DOMContentLoaded', async () => {
  checkCameraAvailability();
  loadGallery();
  
  // Load BlazeFace model
  try {
    model = await blazeface.load();
    console.log('BlazeFace model loaded successfully');
  } catch (err) {
    console.error('Failed to load BlazeFace model:', err);
    showError('AI face detection unavailable. Using motion detection instead.');
  }

  // Event Listeners
  autoCaptureToggle.addEventListener('change', handleAutoCaptureToggle);
  detectionModeSelect.addEventListener('change', (e) => {
    detectionMode = e.target.value;
    updateStatus();
  });
  captureIntervalInput.addEventListener('change', (e) => {
    captureInterval = parseInt(e.target.value) * 1000;
  });
  timerCountdownInput.addEventListener('change', (e) => {
    timerCountdown = parseInt(e.target.value);
  });
});

// Get User Media with compatibility fallback
function getUserMedia(constraints) {
  // Check if navigator.mediaDevices exists
  if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
    return navigator.mediaDevices.getUserMedia(constraints);
  }
  
  // Fallback for older browsers
  const getUserMedia = navigator.getUserMedia || 
                       navigator.webkitGetUserMedia || 
                       navigator.mozGetUserMedia || 
                       navigator.msGetUserMedia;
  
  if (!getUserMedia) {
    throw new Error('getUserMedia is not supported in this browser');
  }
  
  // Wrap the old API in a Promise
  return new Promise((resolve, reject) => {
    getUserMedia.call(navigator, constraints, resolve, reject);
  });
}

// Check HTTPS requirement
function checkHTTPS() {
  const isLocalhost = window.location.hostname === 'localhost' || 
                      window.location.hostname === '127.0.0.1' ||
                      window.location.hostname === '';
  const isHTTPS = window.location.protocol === 'https:';
  
  if (!isHTTPS && !isLocalhost) {
    return {
      required: true,
      message: 'Camera access requires HTTPS. Please access the site over HTTPS or use localhost.'
    };
  }
  return { required: false };
}

// Start Camera
startBtn.addEventListener('click', async () => {
  try {
    // Check HTTPS
    const httpsCheck = checkHTTPS();
    if (httpsCheck.required) {
      showError(httpsCheck.message);
      return;
    }

    // Check if getUserMedia is available
    if (!navigator.mediaDevices && !navigator.getUserMedia && 
        !navigator.webkitGetUserMedia && !navigator.mozGetUserMedia) {
      showError('Camera access is not supported in this browser. Please use a modern browser like Chrome, Firefox, or Safari.');
      return;
    }

    const constraints = {
      video: { 
        width: { ideal: 1280 },
        height: { ideal: 720 },
        facingMode: 'user'
      } 
    };

    // For mobile, prefer front camera
    if (/Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
      constraints.video.facingMode = { ideal: 'user' };
    }

    stream = await getUserMedia(constraints);
    
    if (!stream) {
      throw new Error('No video stream received');
    }
    
    video.srcObject = stream;
    await video.play();
    
    startBtn.style.display = 'none';
    captureBtn.style.display = 'inline-block';
    stopBtn.style.display = 'inline-block';
    capturedPreview.style.display = 'none';
    captureStats.style.display = 'flex';
    
    sessionStartTime = Date.now();
    startSessionTimer();
    
    // Start detection loop
    if (autoCaptureToggle.checked) {
      startAutoCapture();
    } else {
      startDetectionLoop();
    }
    
    updateStatus();
  } catch (err) {
    let errorMessage = 'Failed to access camera: ';
    
    if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
      errorMessage = 'Camera permission denied. Please allow camera access in your browser settings and try again.';
    } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
      errorMessage = 'No camera found. Please connect a camera and try again.';
    } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
      errorMessage = 'Camera is already in use by another application. Please close other apps using the camera.';
    } else if (err.name === 'OverconstrainedError' || err.name === 'ConstraintNotSatisfiedError') {
      errorMessage = 'Camera settings not supported. Trying with default settings...';
      // Try with simpler constraints
      try {
        stream = await getUserMedia({ video: true });
        video.srcObject = stream;
        await video.play();
        startBtn.style.display = 'none';
        captureBtn.style.display = 'inline-block';
        stopBtn.style.display = 'inline-block';
        updateStatus();
        return;
      } catch (retryErr) {
        errorMessage = 'Camera access failed. Please check your camera permissions and try again.';
      }
    } else {
      errorMessage += err.message || 'Unknown error occurred';
    }
    
    showError(errorMessage);
    console.error('Camera access error:', err);
  }
});

// Stop Camera
stopBtn.addEventListener('click', () => {
  stopCamera();
});

function stopCamera() {
  if (stream) {
    stream.getTracks().forEach(track => track.stop());
    stream = null;
    video.srcObject = null;
  }
  
  if (captureIntervalId) {
    clearInterval(captureIntervalId);
    captureIntervalId = null;
  }
  
  if (timerIntervalId) {
    clearInterval(timerIntervalId);
    timerIntervalId = null;
  }
  
  if (sessionTimer) {
    clearInterval(sessionTimer);
    sessionTimer = null;
  }
  
  stopDetectionLoop();
  startBtn.style.display = 'inline-block';
  captureBtn.style.display = 'none';
  stopBtn.style.display = 'none';
  capturedPreview.style.display = 'none';
  captureStats.style.display = 'none';
  autoCaptureEnabled = false;
  autoCaptureToggle.checked = false;
  updateStatus();
  hideCountdown();
  hideFaceDetection();
}

// Manual Capture
captureBtn.addEventListener('click', () => {
  capturePhoto();
});

// Auto Capture Toggle
function handleAutoCaptureToggle() {
  autoCaptureEnabled = autoCaptureToggle.checked;
  
  if (autoCaptureEnabled && stream) {
    startAutoCapture();
  } else {
    stopAutoCapture();
    if (stream) {
      startDetectionLoop();
    }
  }
  updateStatus();
}

// Start Auto Capture
function startAutoCapture() {
  stopAutoCapture();
  
  if (detectionMode === 'timer') {
    startTimerMode();
  } else {
    captureIntervalId = setInterval(() => {
      if (detectionMode === 'face') {
        detectAndCapture();
      } else if (detectionMode === 'motion') {
        detectMotionAndCapture();
      } else if (detectionMode === 'smile') {
        detectAndCapture(); // Smile detection uses face detection
      }
    }, captureInterval);
  }
}

function stopAutoCapture() {
  if (captureIntervalId) {
    clearInterval(captureIntervalId);
    captureIntervalId = null;
  }
  if (timerIntervalId) {
    clearInterval(timerIntervalId);
    timerIntervalId = null;
  }
  hideCountdown();
}

// Timer Mode
function startTimerMode() {
  showCountdown(timerCountdown, () => {
    capturePhoto();
    if (autoCaptureEnabled) {
      setTimeout(() => startTimerMode(), captureInterval);
    }
  });
}

function showCountdown(seconds, callback) {
  let count = seconds;
  countdownOverlay.style.display = 'flex';
  countdownNumber.textContent = count;
  
  timerIntervalId = setInterval(() => {
    count--;
    if (count > 0) {
      countdownNumber.textContent = count;
    } else {
      hideCountdown();
      clearInterval(timerIntervalId);
      timerIntervalId = null;
      if (callback) callback();
    }
  }, 1000);
}

function hideCountdown() {
  countdownOverlay.style.display = 'none';
}

// Face Detection and Capture
async function detectAndCapture() {
  if (isProcessing || !model || !video.readyState === 4) return;
  
  isProcessing = true;
  try {
    const predictions = await model.estimateFaces(video, false);
    
    if (predictions.length > 0) {
      // Face detected
      showFaceDetection();
      
      // Draw detection boxes
      const ctx = detectionCanvas.getContext('2d');
      detectionCanvas.width = video.videoWidth;
      detectionCanvas.height = video.videoHeight;
      ctx.clearRect(0, 0, detectionCanvas.width, detectionCanvas.height);
      
      predictions.forEach(prediction => {
        const start = prediction.topLeft;
        const end = prediction.bottomRight;
        const size = [end[0] - start[0], end[1] - start[1]];
        
        ctx.strokeStyle = '#28a745';
        ctx.lineWidth = 3;
        ctx.strokeRect(start[0], start[1], size[0], size[1]);
      });
      
      // Auto capture if enabled
      if (autoCaptureEnabled) {
        capturePhoto();
      }
    } else {
      hideFaceDetection();
      const ctx = detectionCanvas.getContext('2d');
      ctx.clearRect(0, 0, detectionCanvas.width, detectionCanvas.height);
    }
  } catch (err) {
    console.error('Face detection error:', err);
  } finally {
    isProcessing = false;
  }
}

// Motion Detection
function detectMotionAndCapture() {
  if (!video.readyState === 4) return;
  
  const canvas = document.createElement('canvas');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext('2d');
  ctx.drawImage(video, 0, 0);
  
  if (lastFrame) {
    const motion = detectMotion(lastFrame, canvas);
    if (motion > 0.1 && autoCaptureEnabled) { // Threshold for motion
      capturePhoto();
    }
  }
  
  lastFrame = canvas;
}

function detectMotion(frame1, frame2) {
  // Simple motion detection using pixel difference
  const ctx1 = frame1.getContext('2d');
  const ctx2 = frame2.getContext('2d');
  const data1 = ctx1.getImageData(0, 0, frame1.width, frame1.height);
  const data2 = ctx2.getImageData(0, 0, frame2.width, frame2.height);
  
  let diff = 0;
  for (let i = 0; i < data1.data.length; i += 4) {
    diff += Math.abs(data1.data[i] - data2.data[i]);
  }
  
  return diff / (data1.data.length / 4) / 255;
}

// Detection Loop
let detectionLoopId = null;

function startDetectionLoop() {
  stopDetectionLoop();
  detectionLoopId = setInterval(() => {
    if (detectionMode === 'face' || detectionMode === 'smile') {
      detectAndCapture();
    } else if (detectionMode === 'motion') {
      detectMotionAndCapture();
    }
  }, 100); // Check every 100ms
}

function stopDetectionLoop() {
  if (detectionLoopId) {
    clearInterval(detectionLoopId);
    detectionLoopId = null;
  }
  const ctx = detectionCanvas.getContext('2d');
  ctx.clearRect(0, 0, detectionCanvas.width, detectionCanvas.height);
}

// Capture Photo
function capturePhoto() {
  if (!stream) return;
  
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext('2d');
  
  // Mirror the image for selfie mode
  ctx.translate(canvas.width, 0);
  ctx.scale(-1, 1);
  ctx.drawImage(video, 0, 0);
  ctx.setTransform(1, 0, 0, 1, 0, 0);
  
  capturedImageData = canvas.toDataURL('image/png');
  capturedImage.src = capturedImageData;
  
  // Show captured preview
  capturedPreview.style.display = 'block';
  video.style.display = 'block';
  
  // Update stats
  totalCaptures++;
  totalCapturesEl.textContent = totalCaptures;
  
  // Auto-save to gallery if auto-capture is enabled
  if (autoCaptureEnabled) {
    saveToLocalGallery(capturedImageData);
    setTimeout(() => {
      capturedPreview.style.display = 'none';
    }, 1000);
  }
}

// Retake Photo
retakeBtn.addEventListener('click', () => {
  capturedPreview.style.display = 'none';
  video.style.display = 'block';
  captureBtn.style.display = 'inline-block';
  stopBtn.style.display = 'inline-block';
  retakeBtn.style.display = 'none';
  capturedImageData = null;
});

// Download Image
downloadBtn.addEventListener('click', () => {
  if (capturedImageData) {
    const link = document.createElement('a');
    link.download = `poseperfect-${Date.now()}.png`;
    link.href = capturedImageData;
    link.click();
  }
});

// Save to Gallery
saveToGalleryBtn.addEventListener('click', () => {
  if (capturedImageData) {
    saveToLocalGallery(capturedImageData);
    showSuccess('Photo saved to gallery!');
  }
});

// Take Another Photo
newPhotoBtn.addEventListener('click', () => {
  retakeBtn.click();
});

// Session Timer
function startSessionTimer() {
  sessionTimer = setInterval(() => {
    const elapsed = Math.floor((Date.now() - sessionStartTime) / 1000);
    const minutes = Math.floor(elapsed / 60);
    const seconds = elapsed % 60;
    sessionTimeEl.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
  }, 1000);
}

// Save to Local Storage Gallery
function saveToLocalGallery(imageData) {
  let galleryItems = JSON.parse(localStorage.getItem('poseperfect_gallery') || '[]');
  const item = {
    id: Date.now(),
    image: imageData,
    timestamp: new Date().toISOString()
  };
  galleryItems.push(item);
  localStorage.setItem('poseperfect_gallery', JSON.stringify(galleryItems));
  loadGallery();
}

// Load Gallery
function loadGallery() {
  const galleryItems = JSON.parse(localStorage.getItem('poseperfect_gallery') || '[]');
  
  if (galleryItems.length === 0) {
    gallery.innerHTML = '<p class="text-muted">No photos captured yet. Start taking photos to see them here!</p>';
    return;
  }
  
  gallery.innerHTML = '';
  galleryItems.reverse().forEach(item => {
    const galleryItem = document.createElement('div');
    galleryItem.className = 'gallery-item';
    galleryItem.innerHTML = `
      <img src="${item.image}" alt="Gallery photo">
      <div class="gallery-item-actions">
        <button class="btn btn-sm btn-primary download-gallery-item" data-id="${item.id}">
          <i class="bi bi-download"></i>
        </button>
        <button class="btn btn-sm btn-danger delete-gallery-item" data-id="${item.id}">
          <i class="bi bi-trash"></i>
        </button>
      </div>
      <div class="gallery-item-info">
        ${new Date(item.timestamp).toLocaleString()}
      </div>
    `;
    gallery.appendChild(galleryItem);
  });
  
  // Event listeners
  document.querySelectorAll('.download-gallery-item').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const id = parseInt(e.target.closest('button').dataset.id);
      downloadGalleryItem(id);
    });
  });
  
  document.querySelectorAll('.delete-gallery-item').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const id = parseInt(e.target.closest('button').dataset.id);
      deleteGalleryItem(id);
    });
  });
}

// Clear Gallery
clearGalleryBtn.addEventListener('click', () => {
  if (confirm('Are you sure you want to delete all photos?')) {
    localStorage.removeItem('poseperfect_gallery');
    loadGallery();
    showSuccess('Gallery cleared!');
  }
});

function downloadGalleryItem(id) {
  const galleryItems = JSON.parse(localStorage.getItem('poseperfect_gallery') || '[]');
  const item = galleryItems.find(item => item.id === id);
  if (item) {
    const link = document.createElement('a');
    link.download = `poseperfect-gallery-${id}.png`;
    link.href = item.image;
    link.click();
  }
}

function deleteGalleryItem(id) {
  if (confirm('Delete this photo?')) {
    let galleryItems = JSON.parse(localStorage.getItem('poseperfect_gallery') || '[]');
    galleryItems = galleryItems.filter(item => item.id !== id);
    localStorage.setItem('poseperfect_gallery', JSON.stringify(galleryItems));
    loadGallery();
    showSuccess('Photo deleted!');
  }
}

// Status Updates
function updateStatus() {
  if (autoCaptureEnabled && stream) {
    statusText.textContent = `AI Detection: Active (${detectionMode} mode)`;
    statusIndicator.classList.add('active');
  } else if (stream) {
    statusText.textContent = 'AI Detection: Monitoring';
    statusIndicator.classList.add('active');
  } else {
    statusText.textContent = 'AI Detection: Inactive';
    statusIndicator.classList.remove('active');
  }
}

function showFaceDetection() {
  faceDetectionOverlay.style.display = 'block';
}

function hideFaceDetection() {
  faceDetectionOverlay.style.display = 'none';
}

// Utility Functions
function showError(message) {
  const errorDiv = document.createElement('div');
  errorDiv.className = 'alert alert-danger';
  errorDiv.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; padding: 15px 20px; border-radius: 12px; box-shadow: var(--shadow-xl); max-width: 300px;';
  errorDiv.textContent = message;
  document.body.appendChild(errorDiv);
  
  setTimeout(() => errorDiv.remove(), 5000);
}

function showSuccess(message) {
  const successDiv = document.createElement('div');
  successDiv.className = 'alert alert-success';
  successDiv.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; padding: 15px 20px; border-radius: 12px; box-shadow: var(--shadow-xl); max-width: 300px;';
  successDiv.textContent = message;
  document.body.appendChild(successDiv);
  
  setTimeout(() => successDiv.remove(), 3000);
}

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
  stopCamera();
});
</script>

<?php include 'partials/footer.php'; ?>