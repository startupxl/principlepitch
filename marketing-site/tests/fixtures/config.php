<?php
// Test-only config: points at a port nothing listens on, so tests never reach a database.
return ['db_host' => '127.0.0.1;port=1', 'db_name' => 'none', 'db_user' => 'none', 'db_pass' => 'none', 'secret' => 'test-secret'];
