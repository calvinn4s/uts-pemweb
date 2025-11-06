<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Frames</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fffaf7;
        }
        .frame {
            border: 1px solid #ddd;
            padding: 15px;
            height: 200px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .frame h5 {
            font-weight: bold;
        }
        .bg-orange {
            background-color: #f47c26;
            color: white;
        }
        .bg-lightorange {
            background-color: #fde4d0;
        }
        .blink {
            animation: blink 1s infinite;
        }
        @keyframes blink {
            50% { opacity: 0; }
        }
        .scroll-text {
            white-space: nowrap;
            overflow: hidden;
            position: relative;
        }
        .scroll-text span {
            display: inline-block;
            padding-left: 100%;
            animation: scroll 10s linear infinite;
        }
        @keyframes scroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- First Frame -->
    <div class="frame bg-orange mb-3">
        <h5>First Frame: Name and address</h5>
        <p>Nama: Zoya Calvinna<br>Alamat: Bandung, Jawa Barat</p>
    </div>

    <!-- Second & Third Frame -->
    <div class="row mb-3">
        <div class="col-md-6 frame bg-lightorange">
            <h5>Second frame</h5>
            <p><strong>Bulleted list of qualifications</strong></p>
            <ul>
                <li>HTML & CSS</li>
                <li>JavaScript</li>
            </ul>
        </div>
        <div class="col-md-6 frame bg-lightorange">
            <h5>Third frame</h5>
            <p><strong>Links to favourite sites</strong></p>
            <ul>
                <li><a href="https://www.google.com" target="_blank">Google</a></li>
                <li><a href="https://www.github.com" target="_blank">GitHub</a></li>
            </ul>
        </div>
    </div>

    <!-- Fourth, Fifth, Sixth Frame -->
    <div class="row">
        <div class="col-md-4 frame bg-lightorange">
            <h5>Fourth frame</h5>
            <p><strong>Scrolling message</strong></p>
            <div class="scroll-text">
                <span>Welcome to my website! Enjoy exploring this page! &nbsp; | &nbsp; Keep learning Laravel and Bootstrap!</span>
            </div>
        </div>
        <div class="col-md-4 frame bg-lightorange">
            <h5>Fifth frame</h5>
            <p><strong>Blinking reminders:</strong></p>
            <p class="blink text-danger fw-bold">Don’t forget to submit your assignment!</p>
        </div>
        <div class="col-md-4 frame bg-lightorange">
            <h5>Sixth frame</h5>
            <p><strong>Image</strong></p>
            <img src="flo1.jpg" alt="Example Image" class="img-fluid rounded" style="height: 100px;">
        </div>
    </div>

    <!-- 🔹 Navigation Buttons -->
    <div class="text-center mt-4">
        <button class="btn btn-secondary me-2" id="prevBtn">⬅ Prev</button>
    </div>

</div>

<script>
    // Tombol navigasi
    document.getElementById("prevBtn").onclick = function () {
        window.location.href = "/"; 
    };

</script>

</body>
</html>
