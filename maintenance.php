<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: maintenance_login.html");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Maintenance — Uniticket</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <h1>Maintenance Page (Protected)</h1>
      <nav>
        <a href="index.html">Home</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="card form-card">
      <h2>Data Input Pages</h2>
      <ul>
        <li><a href="input_user.html">Add User</a></li>
        <li><a href="input_event.html">Add Event</a></li>
        <li><a href="input_ticket.html">Add Ticket</a></li>
        <li><a href="input_userticket.html">Link User & Ticket</a></li>
      </ul>
    </section>

    <section class="card form-card">
      <h2>Search Components</h2>
      <ul>
        <li><a href="search_event.html">Search Tickets by Event</a></li>
        <li><a href="search_user.html">Search Tickets by User Email</a></li>
      </ul>
    </section>
  </main>
</body>
</html>
