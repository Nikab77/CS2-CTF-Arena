<?php
$flag1  = "CTF{cookie_value_needs_decoding}";
$flag2  = "CTF{jwt_payload_role_admin_2026}";
$flag3  = "CTF{xored_binary_secret}";
$flag4  = "CTF{fragmented_heap_leak}";
$flag5  = "CTF{weakcrypto}";
$flag6  = "CTF{weak_rsa_small_key_123}";
$flag7  = "CTF{metadata_chain_found}";
$flag8  = "CTF{layered_stego_payload}";
$flag9  = "CTF{prompt_boundary_bypass_found}";
$flag10 = "CTF{docker_volume_backup_exposed}";

for ($i=1; $i<=10; $i++) {
    $f = ${"flag" . $i};
    echo "flag{$i} (" . $f . ") hash: " . hash("sha256", $f) . "\n";
}
?>
