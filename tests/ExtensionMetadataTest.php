<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/framework-stubs.php';
require_once dirname(__DIR__) . '/SendmuxWebApiExt.php';

final class ExtensionMetadataTest extends TestCase
{
    public function testInstalledExtensionShowsQubricsBrandAndContactDetails(): void
    {
        $extension = new SendmuxWebApiExt();

        self::assertSame('Qubrics Sending API', $extension->name);
        self::assertStringContainsString('Qubrics Sending API', $extension->description);
        self::assertSame('Qubrics Team', $extension->author);
        self::assertSame('https://qubrics.com', $extension->website);
        self::assertSame('contact@qubrics.com', $extension->email);
    }

    public function testVersionAndMinimumMailWizzReleaseMatchCorrelatedWebhookContract(): void
    {
        $extension = new SendmuxWebApiExt();

        self::assertSame('0.3.1', $extension->version);
        self::assertSame('2.0.34', $extension->minAppVersion);
    }
}
