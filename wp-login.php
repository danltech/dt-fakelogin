<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>Anmelden &lsaquo; Beispielseite &#8212; WordPress</title>
<link rel="stylesheet" href="/wp-admin/css/login.min.css" />
<meta name='robots' content='noindex, nofollow' />
</head>
<body class="login no-js login-action-login wp-core-ui">
<div id="login">
  <h1><a href="https://example.com/">Beispielseite</a></h1>
  <form name="loginform" id="loginform" action="/wp-login.php" method="post">
    <p>
      <label for="user_login">Benutzername oder E-Mail-Adresse</label>
      <input type="text" name="log" id="user_login" class="input" value="" size="20" autocapitalize="off" autocomplete="username" />
    </p>
    <div class="user-pass-wrap">
      <label for="user_pass">Passwort</label>
      <input type="password" name="pwd" id="user_pass" class="input password-input" value="" size="20" autocomplete="current-password" />
    </div>
    <p class="forgetmenot"><input name="rememberme" type="checkbox" id="rememberme" value="forever" /> <label for="rememberme">Angemeldet bleiben</label></p>
    <p class="submit">
      <input type="submit" name="wp-submit" id="wp-submit" class="button button-primary button-large" value="Anmelden" />
      <input type="hidden" name="redirect_to" value="https://example.com/wp-admin/" />
      <input type="hidden" name="testcookie" value="1" />
    </p>
  </form>
</div>
</body>
</html>
