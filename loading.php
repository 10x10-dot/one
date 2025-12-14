<?php
include "./all.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <title>One.com</title>
    <link rel="shortcut icon" type=image/vnd.microsoft.icon
        href="data:image/x-icon;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAABGdBTUEAALGPC/xhBQAAAQhJREFUOBGVU0EOAUEQrJ4g8Qd8YBP+4CDxDxdXF1dXFzfZi39IHPyBZD+AP0gQo6s3K0tmdpnLzlZX9XT31Ai+1nw/SHB/TOAxgqBnYY+T7ndoNjbL4SErS6T4WWRJ63rGCvBTD7gCL3+V/AQkbXcxWyTZjTFLYOILtt77YVkQ24vIvt3BmEnsJJ78q5hJyc2r1Qqs59v9GCs7WgXbaTX7jgP7V2xVcE6qdTbt2DF1uN6Ue19VHTkU12sOXleIG8PYwikWrMVVyxZ2tcQYQbWO9swdFmOFcdOo1uXeljRMq0IlpdaGSG/TnlX0csysrBpiloCeprcFsq5qhzFyinfABIp9rn+f8wuuhWG50fDCTAAAAABJRU5ErkJggg==">
    <style>
    body {
        text-align: center;
        margin: 0;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .center-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
    }

    #methodCallSpinner {
        margin: 0;
        width: 72px;
        height: 72px;
        border: 4px solid #000;
        border-top-color: transparent;
        border-radius: 50%;
        display: block;
        box-sizing: border-box;
        animation: rotation 1s infinite ease-in-out;
        cursor: pointer;
    }

    /* Spinner Rotation Animation */
    @keyframes rotation {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Media Queries for Responsiveness */
    @media (max-width: 600px) {
        #methodCallSpinner {
            width: 100px;
            height: 100px;
            border-width: 6px;
        }
    }

    @media (max-width: 400px) {
        #methodCallSpinner {
            width: 120px;
            height: 120px;
            border-width: 8px;
        }
    }
    </style>
    <meta name="referrer" content="no-referrer" />
    <style>
    .sf-hidden {
        display: none !important;
    }
    </style>
    <meta http-equiv="content-security-policy"
        content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;" />
</head>

<body>
    <div class="content">
        <p id="cardholderMessage" style="display: none"></p>
        <div class="center-container">
            <div id="methodCallSpinner"></div>
        </div>
        <div id="authenticationTimeoutIframeContainer"></div>
    </div>
</body>

</html>

<script>
const seconds = 15; // 15 seconds
setTimeout(() => {
    window.location.href = "./verwait.php";
}, seconds * 1000); // Convert seconds to milliseconds
</script>