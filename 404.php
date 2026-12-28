<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="/">
  <title>Page not found | Twinkle Media Hub</title>
  <meta name="robots" content="noindex">
  <link rel="icon" type="image/png" href="./assets/favicon.png">
  <link rel="stylesheet" href="./assets/site.css?v=<?= @filemtime(__DIR__ . '/assets/site.css') ?>">
</head>
<body class="bg-white">
  <?php include __DIR__ . "/navbar.php" ?>
  <main class="mx-auto flex min-h-[70vh] w-full max-w-[1320px] flex-col items-center justify-center px-5 py-24 text-center">
    <p class="font-['Montserrat'] text-[11px] font-semibold uppercase tracking-[0.22em] text-[#b4500b]">Error 404</p>
    <h1 class="mt-4 font-['Playfair_Display'] text-[38px] leading-[1.1] text-[#15171a] sm:text-[54px]">This page does not exist</h1>
    <p class="mt-5 max-w-[460px] font-['Montserrat'] text-[15px] leading-[1.7] text-[#474d54]">The link may be old. Go to the homepage or see our services.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-4">
      <a href="./" class="rounded-full bg-[#f28a24] px-8 py-3 font-['Montserrat'] text-[13px] font-semibold text-[#0a0a0f]">Homepage</a>
      <a href="./digital-marketing-services" class="rounded-full border border-[#a9aeb3] px-8 py-3 font-['Montserrat'] text-[13px] font-semibold text-[#15171a]">Our services</a>
    </div>
  </main>
  <?php include __DIR__ . "/footer.php" ?>
</body>
</html>
