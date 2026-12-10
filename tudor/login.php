<?php $page = 'login'; include 'includes/header.php'; ?>
<main class="section auth">
  <div class="container auth-grid">
    <form id="loginForm" class="auth-form login" action="auth.php?action=login" method="post" novalidate>
      <h2>Welcome Back!</h2>
      <input type="email" name="email" placeholder="enter your email" autocomplete="email">
      <small class="err"></small>
      <input type="password" name="password" placeholder="enter your password" autocomplete="current-password">
      <small class="err"></small>
      <p class="switch">don't have an account? <a href="#registerForm" data-focus="registerForm">register new</a></p>
      <button type="submit">Login Now</button>
    </form>

    <form id="registerForm" class="auth-form register" action="auth.php?action=register" method="post" novalidate>
      <h2>Create An Account!</h2>
      <input type="text" name="name" placeholder="enter your name" autocomplete="name">
      <small class="err"></small>
      <input type="email" name="email" placeholder="enter your email" autocomplete="email">
      <small class="err"></small>
      <input type="password" name="password" placeholder="enter your password" autocomplete="new-password">
      <small class="err"></small>
      <input type="password" name="confirm" placeholder="confirm your password" autocomplete="new-password">
      <small class="err"></small>
      <p class="switch">already have an account? <a href="#loginForm" data-focus="loginForm">register now</a></p>
      <button type="submit">Register Now</button>
    </form>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
