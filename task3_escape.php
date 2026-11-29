<?php
/*
TASK 3c - Raw output vs htmlspecialchars()

RAW:      echo '<b>Hi</b>';
          Browser shows: Hi   (in bold). The browser treated it as real HTML.
ESCAPED:  echo htmlspecialchars('<b>Hi</b>');
          Browser shows: <b>Hi</b>   (as text). Source holds &lt;b&gt;Hi&lt;/b&gt;

WHY IT MATTERS (one sentence): htmlspecialchars() turns special characters like
< and > into harmless text, so if a user types <script>...</script> into a form
the browser displays it instead of running it, which prevents XSS
(cross-site scripting) attacks.
*/
echo '<p>Raw: ';
echo '<b>Hi</b>';                          // rendered as bold HTML
echo '</p>';

echo '<p>Escaped: ';
echo htmlspecialchars('<b>Hi</b>');        // shown as plain text
echo '</p>';
