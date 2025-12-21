<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tubs & Chubs - Chubs</title>
    <meta
      name="description"
      content="Chubs landing page with blog placeholders, sidebar notes, and pastel rainbow theme."
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <?php include __DIR__ . "/includes/header.php"; ?>

    <div class="layout">
      <?php include __DIR__ . "/includes/sidebar.php"; ?>

      <main class="content">
        <section class="panel">
          <h1>Welcome to Chubs</h1>
          <p>
            This is the main content area. Swap this text for the latest post
            list, featured entry, or any custom modules.
          </p>
        </section>

        <section class="panel">
          <h2>Blog Placeholder</h2>
          <p>
            This block is ready for dynamic includes or templates. Use it for a
            blog feed, photo log, or whatever you want to highlight.
          </p>
          <div class="placeholder-grid">
            <article class="placeholder-card">
              <h3>Post title</h3>
              <p>Short teaser text goes here.</p>
            </article>
            <article class="placeholder-card">
              <h3>Post title</h3>
              <p>Short teaser text goes here.</p>
            </article>
            <article class="placeholder-card">
              <h3>Post title</h3>
              <p>Short teaser text goes here.</p>
            </article>
          </div>
        </section>
      </main>
    </div>

    <?php include __DIR__ . "/includes/footer.php"; ?>
  </body>
</html>
