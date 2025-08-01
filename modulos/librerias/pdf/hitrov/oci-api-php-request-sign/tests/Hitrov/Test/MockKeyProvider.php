<?php

namespace Hitrov\Test;

use Hitrov\OCI\KeyProvider\KeyProviderInterface;

class MockKeyProvider implements KeyProviderInterface
{
    const OCI_TENANCY_ID = 'ocid1.tenancy.oc1..dfasdf';
    const OCI_USER_ID = 'ocid1.user.oc1..asdfdasf';
    const OCI_KEY_FINGERPRINT = '20:3b:97:13asdfsadf';

    const OCI_PRIVATE_KEY = <<<EOT
-----BEGIN RSA PRIVATE KEY-----
sadfasdfsda
-----END RSA PRIVATE KEY-----
EOT;

    /**
     * @return string
     */
    public function getKeyId(): string
    {
        return implode('/', [
            self::OCI_TENANCY_ID,
            self::OCI_USER_ID,
            self::OCI_KEY_FINGERPRINT,
        ]);
    }

    /**
     * @return string
     */
    public function getPrivateKey(): string
    {
        return self::OCI_PRIVATE_KEY;
    }

}
