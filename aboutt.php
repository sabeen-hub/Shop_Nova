<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Flip About</title>
  <style>
    body {
      font-family: 'Georgia', serif;
      background: #f0f0f0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .book {
      width: 600px;
      height: 400px;
      perspective: 2000px;
      position: relative;
    }

    .cover {
      width: 50%;
      height: 100%;
      background: brown;
      color: white;
      font-size: 2rem;
      font-weight: bold;
      display: flex;
      justify-content: center;
      align-items: center;
      position: absolute;
      top: 0;
      left: 0;
      transform-origin: left;
      transition: transform 1s;
      z-index: 2;
      border-radius: 4px 0 0 4px;
    }

    .book:hover .cover {
      transform: rotateY(-180deg);
      z-index: 0;
    }

    .pages {
      display: flex;
      width: 50%;
      height: 100%;
      background: #fffaf0;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      overflow: hidden;
    }

    .page {
      flex: 1;
      padding: 30px;
      line-height: 1.6;
    }

    .left-page {
      background: #fdfdf5;
    }

    .right-page {
      background: #fff;
    }

    .right-page h3 {
      margin-top: 0;
      color: darkred;
    }
  </style>
</head>
<body>

  <div class="book">
    <!-- Cover -->
    <div class="cover">ABOUT US</div>

    <!-- Inside Pages -->
    <div class="pages">
      <!-- Left page (blank) -->
      <div class="page left-page">

            <p>
          We are a passionate team dedicated to delivering high-quality products. 
          Our mission is to blend creativity and functionality in everything we do. 
          With years of experience, we continue to grow while keeping our values intact.
        </p>
        <p>
          Every project we create is like a new chapter in our journey. 
          Thank you for being part of our story!
        </p>
      </div>

      <!-- Right page (with content) -->

  </div>

</body>
</html>
