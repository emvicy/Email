# Changelog

**added**

- `etc/config/Email/config/_queue.php`

**changed**    
**deprecated**
**removed**  
**fixed**  
**security**

------------------------------------------------------------------------------------------------------------------------

## [Released]

### [2.1] - 2026-12-11, https://github.com/emvicy/Email/releases/tag/2.1

**changed**

- `etc/config/Email/composer.json`: "phpmailer/phpmailer":"v7.4.*" => to => "phpmailer/phpmailer":"v7.5.**"

**removed**

- `etc/config/Email/composer.lock`

---

### [2.0.0] - 2026-12-04, https://github.com/emvicy/Email/releases/tag/2.0.0

**changed**

- `etc/config/Email/composer.json`: "phpmailer/phpmailer":"v6.8.*" => to => "phpmailer/phpmailer":"v7.4.*"

---

### [1.1.1] - 2025-06-08, https://github.com/emvicy/Email/releases/tag/1.1.1

fixed

- '\Email\Model\Smtp::sendViaPhpMailer`: catch Exceptions

---

### [1.1] - 2025-01-07, https://github.com/emvicy/Email/releases/tag/1.1

**added**

- `\Email\Controller\Index::__destruct`: Event `email.controller.index.__destruct`
- `\Email\Controller\Index::spool|escalate|cleanup`: Lock process
- Events `email.model.index.spool.sendBefore`, `email.model.index.spool.oSendResponse`, `email.model.index.spool.bRename`

**removed**

- Direct writing to log files

**fixed**

- PHP8.4 Compatibility
  - `Controller/Index.php`, `Model/Index.php`: Implicitly marking parameter (…) as nullable is deprecated, the explicit nullable type must be used instead

---

### [1.0.0] - 2024-03-11, https://github.com/emvicy/Email/releases/tag/1.0.0

- first Release
