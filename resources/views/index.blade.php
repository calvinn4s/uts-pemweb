<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <title>Soal Essay: Document Object Model</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: white;
        text-align: left;
      }

      h1 {
        text-align: left;
      }

      #top-images {
        text-align: left;
        margin-bottom: 15px;
      }

      #top-images img {
        width: 120px;
        height: 120px;
        margin: 1px;
        cursor: pointer;
        border: 1px solid #333;
      }

      #text1 {
        text-align: justify;
        margin-left: 0;
        line-height: 1.5;
      }

      form {
        text-align: left;
        margin-top: 15px;
      }

      input[type="button"],
      button {
        margin: 5px;
        padding: 6px 10px;
        border: 1px solid #333;
        background-color: #eee;
        cursor: pointer;
        transition: 0.3s;
      }

      input[type="button"]:hover,
      button:hover {
        background-color: #ccc;
      }

      #basket {
        border: 4px solid black;
        margin-left: 0;
        min-height: 100px;
        padding: 10px;
      }

      #basket img {
        width: 120px;
        height: 100px;
        cursor: pointer;
      }

      #basketstat {
        margin: 0;
        padding-top: 5px;
        font-style: italic;
      }

      /* === Popup Custom === */
      #popup-bg {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1000;
      }

      #popup-box {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #eee;
        border: 2px solid #555;
        width: 300px;
        padding: 15px;
        box-shadow: 3px 3px 8px rgba(0, 0, 0, 0.3);
      }

      #popup-box h3 {
        margin: 0 0 10px 0;
        font-size: 16px;
        background: #ccc;
        padding: 5px;
        text-align: center;
        border-bottom: 1px solid #888;
      }

      #popup-box input[type="text"] {
        width: 90%;
        padding: 5px;
        margin-bottom: 10px;
      }

      #popup-box button {
        padding: 5px 10px;
        margin-right: 5px;
        border: 1px solid #555;
        background-color: #ddd;
        cursor: pointer;
      }

      #popup-box button:hover {
        background-color: #bbb;
      }
    </style>
  </head>

  <body id="bd">
    <h1>Soal Essay: Document Object Model</h1>

    <div id="top-images">
      <img id="img1" src="flo1.jpg" alt="Flower 1" />
      <img id="img2" src="flo2.jpg" alt="Flower 2" />
      <img id="img3" src="flo3.jpg" alt="Flower 3" />
    </div>

    <div>
      <p id="text1">
        Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim
        veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea
        commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
        velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint
        occaecat cupidatat non proident, sunt in culpa qui officia deserunt
        mollit anim id est laborum.
      </p>
    </div>

    <form action="#">
      <input type="button" id="chtext" value="Change Text Color" />
      <input type="button" id="bccol" value="Change Background Color" />
      <!-- 🔹 Tombol Next -->
      <button type="button" id="nextBtn">Next</button>
    </form>

    <div id="basket">
      <p id="basketstat">The flower basket currently contains 0 flowers.</p>
    </div>

    <!-- Custom Popup -->
    <div id="popup-bg">
      <div id="popup-box">
        <p>Input your color:</p>
        <input type="text" id="popup-input" placeholder="e.g. yellow" />
        <div>
          <button id="ok-btn">OK</button>
          <button id="cancel-btn">Cancel</button>
        </div>
      </div>
    </div>

    <script>
      window.onload = function () {
        const img1 = document.getElementById("img1");
        const img2 = document.getElementById("img2");
        const img3 = document.getElementById("img3");
        const basket = document.getElementById("basket");
        const basketStat = document.getElementById("basketstat");
        const text1 = document.getElementById("text1");
        const changeTextColor = document.getElementById("chtext");
        const changeBgColor = document.getElementById("bccol");
        const body = document.getElementById("bd");
        const nextBtn = document.getElementById("nextBtn");

        let flowerCount = 0;

        function updateBasketStatus() {
          basketStat.textContent = `The flower basket currently contains ${flowerCount} flowers.`;
        }

        function addFlower(src) {
          const flower = document.createElement("img");
          flower.src = src;
          flower.alt = "Flower in basket";
          flower.onclick = function () {
            basket.removeChild(flower);
            flowerCount--;
            updateBasketStatus();
          };
          basket.appendChild(flower);
          flowerCount++;
          updateBasketStatus();
        }

        img1.onclick = function () {
          addFlower(img1.src);
        };
        img2.onclick = function () {
          addFlower(img2.src);
        };
        img3.onclick = function () {
          addFlower(img3.src);
        };

        // === Custom Popup ===
        const popupBg = document.getElementById("popup-bg");
        const popupInput = document.getElementById("popup-input");
        const okBtn = document.getElementById("ok-btn");
        const cancelBtn = document.getElementById("cancel-btn");

        function showPopup(callback) {
          popupBg.style.display = "block";
          popupInput.value = "";
          popupInput.focus();

          okBtn.onclick = function () {
            popupBg.style.display = "none";
            callback(popupInput.value);
          };

          cancelBtn.onclick = function () {
            popupBg.style.display = "none";
          };
        }

        changeTextColor.onclick = function () {
          showPopup(function (val) {
            if (val) text1.style.color = val;
          });
        };

        changeBgColor.onclick = function () {
          showPopup(function (val) {
            if (val) body.style.backgroundColor = val;
          });
        };

        // === Tombol Next ===
        nextBtn.onclick = function () {
  window.location.href = "/boots";
};
      };
    </script>
  </body>
</html>
