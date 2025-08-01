<?php
	$configs = new Configuration();
	$configs->setEnvironment("PRODUCCION");
	$configs->setWebpayCert(
		"-----BEGIN CERTIFICATE-----\n" .
		"-----END CERTIFICATE-----\n"
	);

	$configs->setCommerceCode("597035416188");
	$configs->setPrivateKey(
		"-----BEGIN RSA PRIVATE KEY-----\n" .
		"KMc+SHMd05SFCYUd15EoL165i04dkcXu8Ywihr2Q1rLUE/UgYOYQtWI=\n" .
		"-----END RSA PRIVATE KEY-----\n"
	);
	$configs->setPublicCert(
		"-----BEGIN CERTIFICATE-----\n" .
		"SBFxsUf1vk8=\n" .
		"-----END CERTIFICATE-----\n"
	);
?>