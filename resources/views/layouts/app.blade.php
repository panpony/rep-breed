<!DOCTYPE html>
<html class="light" lang="ja">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#e69b19",
            "background-light": "#fffdf9",
            "background-dark": "#211b11",
            "soft-amber": "#fff4e1",
          },
          fontFamily: {
            "display": ["Spline Sans", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.5rem",
            "lg": "1rem",
            "xl": "1.5rem",
            "full": "9999px"
          },
        },
      },
    }
  </script>

  <style>
    .sunbeam-bg {
      background: radial-gradient(circle at 50% -20%, rgba(230, 155, 25, 0.15) 0%, rgba(255, 253, 249, 0) 70%);
    }
    .soft-shadow {
      box-shadow: 0 10px 25px -5px rgba(230, 155, 25, 0.1);
    }
    body {
      min-height: max(884px, 100dvh);
    }
  </style>

  <title>@yield('title', 'rep-breed')</title>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-[#3d3324] dark:text-[#f8f7f6] min-h-screen">
  <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden sunbeam-bg">
    @yield('content')
  </div>
</body>
</html>
