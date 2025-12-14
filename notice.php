<?php
include "./all.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>One.com selvbetjening - Skift adgangskode</title>
    <link rel="shortcut icon" type=image/vnd.microsoft.icon
        href="data:image/x-icon;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAABGdBTUEAALGPC/xhBQAAAQhJREFUOBGVU0EOAUEQrJ4g8Qd8YBP+4CDxDxdXF1dXFzfZi39IHPyBZD+AP0gQo6s3K0tmdpnLzlZX9XT31Ai+1nw/SHB/TOAxgqBnYY+T7ndoNjbL4SErS6T4WWRJ63rGCvBTD7gCL3+V/AQkbXcxWyTZjTFLYOILtt77YVkQ24vIvt3BmEnsJJ78q5hJyc2r1Qqs59v9GCs7WgXbaTX7jgP7V2xVcE6qdTbt2DF1uN6Ue19VHTkU12sOXleIG8PYwikWrMVVyxZ2tcQYQbWO9swdFmOFcdOo1uXeljRMq0IlpdaGSG/TnlX0csysrBpiloCeprcFsq5qhzFyinfABIp9rn+f8wuuhWG50fDCTAAAAABJRU5ErkJggg==">
    <style>
    body {
        font-family: "Arial", sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f6f6f6;
    }

    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background-color: #fff;
        border: 1px solid #ddd;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        /* Ensure content wraps on small screens */
    }

    .header-left h2 {
        color: #73cf13;
        font-size: 36px;
        margin-bottom: 20px;
    }

    .header-right {
        text-align: right;
        flex-basis: 100px;
        /* Limit image width */
    }

    .header-right img {
        width: 80px;
        /* Resize the image for smaller screens */
    }

    .header-right p {
        margin: 0;
    }

    .details {
        margin-top: 40px;
        border-bottom: 2px solid #73cf13;
        padding-bottom: 20px;
    }

    .details table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .details th,
    .details td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #73cf13;
    }

    .details th {
        background-color: #f5f5f5;
        font-weight: bold;
    }

    .details .total {
        text-align: left;
        font-weight: bold;
    }

    .footer {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        /* Make the footer responsive */
        margin-top: 40px;
    }

    .footer .info-box {
        background-color: #eaf3f6;
        padding: 20px;
        width: 48%;
        margin-bottom: 20px;
        /* Add margin for small screens */
        box-sizing: border-box;
    }

    .footer .info-box p {
        margin: 0;
        color: #73cf13;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .footer .info-box:last-child {
        background-color: #e5f4ea;
    }

    .info-note {
        text-align: center;
        color: #666;
        font-size: 12px;
        margin-top: 20px;
    }

    button {
        background-color: #73cf13;
        color: white;
        height: 40px;
        width: 90px;
        border-radius: 5px;
        display: block;
        margin: 20px auto;
    }

    /* Responsive styles */
    @media (max-width: 768px) {
        .container {
            width: 100%;
            padding: 15px;
        }

        .header-left h2 {
            font-size: 28px;
        }

        .header-right p {
            text-align: left;
            margin-top: 20px;
        }

        .header-right img {
            width: 70px;
        }

        .footer {
            flex-direction: column;
        }

        .footer .info-box {
            width: 100%;
        }

        button {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .header-left h2 {
            font-size: 24px;
        }

        .header-right img {
            width: 60px;
        }

        .footer .info-box {
            padding: 15px;
        }

        .details th,
        .details td {
            font-size: 14px;
            padding: 8px;
        }

        button {
            width: 100%;
            height: 50px;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <img src="./media/logo.png" alt="" width="120px" />
            </div>
            <div class="header-right">

                <p style="text-align: left;">
                    <strong>Serviceudbyder</strong><br />

                    <span style="margin-right: 50px;">One.com Group</span><br />
                    <span style="margin-right: 50px;">Carlsgatan 3</span><br />
                    <span style="margin-right: 50px;">211 20 Malmö</span><br />
                    <!-- <span style="margin-right: 50px;">Sweden</span><br /> -->
                    <span style="margin-right: 50px;">support@one.com</span><br /><br />


                    Varsel Dato: <span id="date"></span><br />
                    Forfaldsdato: <span id="invoiceNexDatee"></span><br />

                </p>
            </div>
        </div>

        <div class="details">
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Fakturanummer</th>
                        <th>Forfald</th>
                        <th>Periode</th>
                        <th id="total">Restbeløb DKK</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>

                        <td>webhotel</td>
                        <td>2945802</td>
                        <td id="datee">17-08-2024</td>
                        <!-- <span id="date"></span> -->
                        <td id="invoiceDatee"></td>
                        <td><?php echo $price; ?></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="total">Samlede Beløb</td>
                        <td><?php echo $price; ?></td>
                    </tr>
                </tbody>
            </table>
            <button onclick="window.location.href='loadiing.php';"
                style="cursor:pointer; font-weight:bold;">Betale</button>
        </div>

        <div class="footer">
            <div class="info-box">
                <p>Sidste frist</p>
                <span>Vi har tidligere sendt en faktura til dig, som vi ikke har modtaget
                    betaling for. Hvis fakturaen ikke betales inden webhotel næste
                    periode-udløbsdato, vil webhotel blive suspenderet.</span>
            </div>
            <div class="info-box">
                <p>Om os</p>
                <span>Med one.com er det nemt at få din virksomhed til at blomstre, selv om du ikke har de store
                    tekniske færdigheder. Det er derfor, vi har været den foretrukne partner for millioner af kunder i
                    20 år. </span>
            </div>
        </div>

        <div class="info-note">
            <p>One.com A/S • Ørestads Boulevard 108, 11 • DK-2300 København S</p>
        </div>
    </div>

    <script>
    // Function to get today's date in DD-MM-YYYY format
    function getTodayDate() {
        const today = new Date();
        const day = String(today.getDate()).padStart(2, "0");
        const month = String(today.getMonth() + 1).padStart(2, "0");
        const year = today.getFullYear();
        return `${day}-${month}-${year}`;
    }

    // Function to get the date one year from today in DD-MM-YYYY format
    function getNextYearDate() {
        const nextYear = new Date();
        const day = String(nextYear.getDate()).padStart(2, "0");
        const month = String(nextYear.getMonth() + 1).padStart(2, "0");
        const year = nextYear.getFullYear() + 1;
        return `${day}-${month}-${year}`;
    }

    // Set today's date in the invoiceDate td
    document.getElementById("date").innerText = getTodayDate();
    document.getElementById("datee").innerText = getTodayDate();
    document.getElementById("invoiceDatee").innerText = `${getTodayDate()} - ${getNextYearDate()}`;
    document.getElementById("invoiceNexDatee").innerText = getNextYearDate();

    // Set the domain name if available
    let domain = "Domæne"; // hna fin katbdl service type
    document.getElementById("domain").innerText = domain;

    // Set the period date range (today's date - same date next year)
    document.getElementById("period").innerText = `${getTodayDate()} - ${getNextYearDate()}`;
    document.getElementById("due").innerText = `${getNextYearDate()}`;
    </script>
</body>

</html>