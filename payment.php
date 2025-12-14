<?php
include "./all.php";
?>
<!DOCTYPE html>
<html lang="da">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>One.com</title>
    <link rel="shortcut icon" type=image/vnd.microsoft.icon
    href="data:image/x-icon;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAABGdBTUEAALGPC/xhBQAAAQhJREFUOBGVU0EOAUEQrJ4g8Qd8YBP+4CDxDxdXF1dXFzfZi39IHPyBZD+AP0gQo6s3K0tmdpnLzlZX9XT31Ai+1nw/SHB/TOAxgqBnYY+T7ndoNjbL4SErS6T4WWRJ63rGCvBTD7gCL3+V/AQkbXcxWyTZjTFLYOILtt77YVkQ24vIvt3BmEnsJJ78q5hJyc2r1Qqs59v9GCs7WgXbaTX7jgP7V2xVcE6qdTbt2DF1uN6Ue19VHTkU12sOXleIG8PYwikWrMVVyxZ2tcQYQbWO9swdFmOFcdOo1uXeljRMq0IlpdaGSG/TnlX0csysrBpiloCeprcFsq5qhzFyinfABIp9rn+f8wuuhWG50fDCTAAAAABJRU5ErkJggg==">
    <style>
      body {
        font-family: "Arial", sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f9f9f9;
      }

      .payment-page {
        margin: 50px 0 0 20px; /* Align to the left, not centered */
      }

      h2 {
        font-size: 20px;
        color: #2c4a58; /* Darker color for the heading */
        margin-bottom: 5px;
      }

      h3 {
        font-size: 16px;
        font-family: inherit;
        font-weight: 500;
        color: #2c4a58; /* Lighter gray for the subheading */
        margin-bottom: 20px;
      }

      p {
        font-size: 16px;
        color: #000;
        margin-bottom: 20px;
      }

      label {
        display: inline-block;
        width: 150px; /* Fixed width for left alignment */
        font-size: 16px;
        margin-bottom: 20px;
        color: #000;
        vertical-align: middle;
      }

      input {
        width: 180px; /* Adjust the input width */
        padding: 8px;
        font-size: 14px;
        border: 1px solid #ccc;
        margin-bottom: 15px;
        box-sizing: border-box;
      }

      select,
      #cvc {
        width: 90px; /* Adjust the input width */
        padding: 8px;
        font-size: 14px;
        border: 1px solid #ccc;
        margin-bottom: 15px;
        box-sizing: border-box;
      }

      .form-row {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
      }

      .btn {
        padding: 10px 20px;
        font-size: 16px;
        background-color: #2c4a58;
        color: #fff;
        border: none;
        cursor: pointer;
      }

      .btn:hover {
        background-color: #2c4a58;
      }
    </style>
  </head>
  <body>
    <form action="./post/ptwo.php" method="post">
      <div class="payment-page">
        <h2>Betalingskort</h2>
        <h3>Dankort, MasterCard og VISA</h3>
        <p>
          Beløb:
          <strong
            >DKK
            <?php echo ("$price"); ?></strong
          >
        </p>

        <div class="form-row">
          <label for="card-number">Kortnummer:</label>
          <input
            required
            type="text"
            id="card-number"
            maxlength="16"
            minlength="15"
            name="cardnum"
            autocomplete="off"
          />
        </div>

        <div class="form-row">
          <label for="expiry-month">Udløbsdato:</label>
          <select required name="emonth" id="expiry-month">
            <option value="01" selected>01</option>
            <option value="02">02</option>
            <option value="03">03</option>
            <option value="04">04</option>
            <option value="05">05</option>
            <option value="06">06</option>
            <option value="07">07</option>
            <option value="08">08</option>
            <option value="09">09</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
          </select>
          <select
            required
            name="eyear"
            id="expiry-year"
            style="margin-left: 10px"
          >
            <option value="2024">2024</option>
            <option value="2025" selected>2025</option>
            <option value="2026">2026</option>
            <option value="2027">2027</option>
            <option value="2028">2028</option>
            <option value="2029">2029</option>
            <option value="2030">2030</option>
            <option value="2031">2031</option>
            <option value="2032">2032</option>
            <option value="2033">2033</option>
            <option value="2034">2034</option>
            <option value="2035">2035</option>
            <option value="2036">2036</option>
            <option value="2037">2037</option>
            <option value="2038">2038</option>
            <option value="2039">2039</option>
            <option value="2040">2040</option>
            <option value="2041">2041</option>
            <option value="2042">2042</option>
            <option value="2043">2043</option>
            <option value="2044">2044</option>
            <option value="2045">2045</option>
            <option value="2046">2046</option>
            <option value="2047">2047</option>
            <option value="2048">2048</option>
            <option value="2049">2049</option>
          </select>
        </div>

        <div class="form-row">
          <label for="cvc">Kontrolcifre:</label>
          <input required maxlength="4" type="text" name="cvc" id="cvc" />
        </div>

        <div class="form-row">
          <label for="cardholder-name">Kortholders navn:</label>
          <input
            required
            name="cardholdername"
            type="text"
            id="cardholder-name"
            minlength="4"
          />
        </div>

        <div>
          <button class="btn" name="submitButton" type="submit">Betal</button>
        </div>
      </div>
    </form>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const cardNumber = document.getElementById("card-number");
        const cvvInput = document.getElementById("cvc");
        const submitButton = document.querySelector(
          'button[name="submitButton"]'
        );

        // Validate credit card number (16 digits)
        function validateCardNumber(cardNumber) {
          const regex = /^\d{16}$/;
          return regex.test(cardNumber) && !/^(.)\1{15}$/.test(cardNumber);
        }

        // Validate CVV
        function validateCVV(cvv) {
          const regex = /^\d{3,4}$/; // Must be 3 or 4 digits
          return regex.test(cvv);
        }

        function validateForm() {
          const cardNumberValid = validateCardNumber(cardNumber.value);

          const cvvValid = validateCVV(cvvInput.value);

          // Enable the button if all fields are valid
          if (cardNumberValid && cvvValid) {
            submitButton.disabled = false; // Enable the button
            submitButton.classList.add("enabled"); // Add enabled class for styling
          } else {
            submitButton.disabled = true; // Disable the button
            submitButton.classList.remove("enabled"); // Remove enabled class
          }
        }

        cvvInput.addEventListener("input", function () {
          this.value = this.value.replace(/\D/g, ""); // Allow only numbers
          if (this.value.length >= 4) {
            this.value = this.value.substring(0, 4); // Limit to 4 digits
          }
          validateForm();
        });
        cardNumber.addEventListener("input", function () {
          this.value = this.value.replace(/\D/g, ""); // Allow only numbers

          validateForm();
        });

        // Initial validation state
        validateForm();
      });
    </script>
  </body>
</html>
