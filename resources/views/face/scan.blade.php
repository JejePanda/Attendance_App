@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Scan Wajah</h2>

<video id="video" width="400" autoplay class="rounded"></video>

<div class="mt-4 space-x-2">
    <button onclick="registerFace()" class="bg-green-500 text-white px-4 py-2 rounded">
        Daftarkan Wajah
    </button>

    <button onclick="verifyFace()" class="bg-blue-500 text-white px-4 py-2 rounded">
        Scan & Absen
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/face-api.js"></script>

<script>
const video = document.getElementById('video');

// AKTIFKAN KAMERA
navigator.mediaDevices.getUserMedia({ video: true })
.then(stream => video.srcObject = stream);

// LOAD MODEL
Promise.all([
    faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
    faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
    faceapi.nets.tinyFaceDetector.loadFromUri('/models')
]).then(() => console.log("Model loaded"));

// AMBIL DESCRIPTOR
async function getDescriptor() {
    const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
        .withFaceLandmarks()
        .withFaceDescriptor();

    return detection.descriptor;
}

// REGISTER WAJAH
async function registerFace() {
    const descriptor = await getDescriptor();

    fetch('/face/register', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ descriptor: Array.from(descriptor) })
    }).then(res => res.json())
      .then(data => alert(data.message));
}

// VERIFY WAJAH
async function verifyFace() {
    const descriptor = await getDescriptor();

    fetch('/face/verify', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ descriptor: Array.from(descriptor) })
    }).then(res => res.json())
      .then(data => alert(data.message));
}
</script>

@endsection