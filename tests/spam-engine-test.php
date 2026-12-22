<?php
// Standalone regression tests. Run: php tests/spam-engine-test.php
define( 'ABSPATH', __DIR__ );
function __( $message, $domain ) { return $message; }
function rgar( $array, $key ) { return $array[ $key ] ?? null; }
function is_email( $email ) { return filter_var( $email, FILTER_VALIDATE_EMAIL ); }

require __DIR__ . '/../includes/class-gfsc-spam-engine.php';

$engine = new GFSC_Spam_Engine();
$form = array( 'fields' => array( (object) array( 'type' => 'text', 'id' => 2 ) ) );
$context = array(
    'email_field_id' => '1',
    'blocked_domains' => array( 'sharklasers.com', 'tempmail', '10minutemail' ),
    'blocked_emails' => array( 'known@example.org' ),
    'whitelist' => array( 'trusted@sharklasers.com', 'trusted.example.org' ),
);
$cases = array(
    array( 'real@example.org', 'สมชาย', false ),
    array( 'real@example.org', 'Иванов', false ),
    array( 'real@example.org', '12345678', false ),
    array( 'real@example.org', 'BMW', false ),
    array( 'real@example.org', 'strengths', false ),
    array( 'real@example.org', 'JavaScript', false ),
    array( 'real@example.org', 'Hello, I need help with my order.', false ),
    array( 'real+sharklasers.com@example.org', 'Hello', false ),
    array( 'real@notsharklasers.com', 'Hello', false ),
    array( 'real@sharklasers.com.example.org', 'Hello', false ),
    array( 'real@nottempmail.org', 'Hello', false ),
    array( 'real@sub.sharklasers.com', 'Hello', true ),
    array( 'real@sharklasers.com', 'Hello', true ),
    array( 'real@tempmail.org', 'Hello', true ),
    array( 'real@10minutemail.net', 'Hello', true ),
    array( 'trusted@sharklasers.com', 'xKqWpZtRv', false ),
    array( 'person@trusted.example.org', 'xKqWpZtRv', false ),
    array( 'person@sub.trusted.example.org', 'xKqWpZtRv', false ),
    array( 'person@untrusted.example.org', 'xKqWpZtRv', true ),
    array( 'known@example.org', 'Hello', true ),
    array( 'real@example.org', 'xKqWpZtRv', true ),
    array( 'real@example.org', 'aXeYoZuQa', true ),
    array( 'real@example.org', 'пишите в телеграм', true ),
    array( 'real@office123.example.org', 'Hello', false ),
    array( 'john.2026.smith@gmail.com', 'Hello', false ),
    array( 'j.85.2.4.7@gmail.com', 'Hello', true ),
);
foreach ( $cases as $index => $case ) {
    list( $email, $value, $expected ) = $case;
    $result = $engine->get_spam_reason( $form, array( '1' => $email, '2' => $value ), $context );
    if ( ( null !== $result['reason'] ) !== $expected ) {
        fwrite( STDERR, 'Failed case ' . ( $index + 1 ) . ': ' . json_encode( $case ) . PHP_EOL );
        exit( 1 );
    }
}
echo count( $cases ) . " regression cases passed\n";
