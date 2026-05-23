<?php
require_once "db.php";

$baseDir = __DIR__ . "/challenge-files";

function makeFolder($path) {
    if (!is_dir($path)) mkdir($path, 0777, true);
}

function writeFileSafe($path, $content) {
    file_put_contents($path, trim($content));
}

// Flags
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

// Make folders
makeFolder($baseDir);
makeFolder($baseDir . "/session");
makeFolder($baseDir . "/binary");
makeFolder($baseDir . "/crypto");
makeFolder($baseDir . "/stego");
makeFolder($baseDir . "/ai-docker");

// Define challenges
$challenges = [
    // Session Hijacking
    [
        "slug"=>"weak-cookie-session",
        "title"=>"Cookie Mirage",
        "category"=>"Session Hijacking",
        "difficulty"=>"Medium",
        "points"=>100,
        "summary"=>"Investigate leaked session-related evidence from a public debug log.",
        "research_basis"=>"Based on recent research around browser cookie protection, malicious extensions, and exposed session tokens.",
        "description"=>"A debug endpoint accidentally exposed session-related information. Inspect the evidence file and recover the hidden value.",
        "hint1"=>"Do not only look at normal login lines. Debug lines are usually more dangerous.",
        "hint2"=>"Some web values are stored in encoded form before being logged.",
        "flag"=>$flag1,
        "file_path"=>"challenge-files/session/session_access"
    ],
    [
        "slug"=>"admin-session-replay",
        "title"=>"Admin Session Replay",
        "category"=>"Session Hijacking",
        "difficulty"=>"Hard",
        "points"=>200,
        "summary"=>"Analyse a captured token from a simulated admin session incident.",
        "research_basis"=>"Inspired by recent work on session theft, browser token exposure, and weak token validation.",
        "description"=>"A suspicious admin token was captured during incident response. Inspect the token structure and identify the sensitive value hidden inside.",
        "hint1"=>"The token has multiple parts separated by dots.",
        "hint2"=>"Focus on the payload, not the header.",
        "flag"=>$flag2,
        "file_path"=>"challenge-files/session/admin_token.jwt"
    ],

    // Binary Exploitation
    [
        "slug"=>"binary-xor-vault",
        "title"=>"XOR Vault",
        "category"=>"Binary Exploitation",
        "difficulty"=>"Medium",
        "points"=>100,
        "summary"=>"Use static analysis to recover a secret from a simple C program.",
        "research_basis"=>"Based on recent vulnerability detection research involving unsafe code patterns and binary analysis.",
        "description"=>"A developer tried to hide a secret using a weak XOR transformation. Analyse the source file and recover the original flag.",
        "hint1"=>"The program does not print the secret directly from a normal string variable.",
        "hint2"=>"Look for a repeated operation applied to every encoded value.",
        "flag"=>$flag3,
        "file_path"=>"challenge-files/binary/vault_checker.c"
    ],
    [
        "slug"=>"format-crash-leak",
        "title"=>"Crash Dump Leak",
        "category"=>"Binary Exploitation",
        "difficulty"=>"Hard",
        "points"=>200,
        "summary"=>"Recover a secret from fragmented memory-disclosure evidence.",
        "research_basis"=>"Inspired by modern research on memory corruption, stack analysis, crash dumps, and automated vulnerability detection.",
        "description"=>"A simulated vulnerable application leaked memory fragments into a crash report. Reconstruct the suspicious byte stream to recover the flag.",
        "hint1"=>"The stack addresses are noise. The labelled memory fragments are more important.",
        "hint2"=>"Join the fragments in order before trying to decode them.",
        "flag"=>$flag4,
        "file_path"=>"challenge-files/binary/payment_crash.dmp"
    ],

    // Cryptography
    [
        "slug"=>"weak-md5-hash",
        "title"=>"Broken Hash Vault",
        "category"=>"Cryptography",
        "difficulty"=>"Medium",
        "points"=>100,
        "summary"=>"Recover a weakly protected value from a fast hash.",
        "research_basis"=>"Based on recent research about cryptographic library misuse, weak hashing, and insecure implementation choices.",
        "description"=>"A developer used MD5 to protect a sensitive value. Use the provided dictionary and submit the recovered value in the required flag format.",
        "hint1"=>"This is not encryption. It is a hash.",
        "hint2"=>"Try the small dictionary before using bigger tools.",
        "flag"=>$flag5,
        "file_path"=>"challenge-files/crypto/hash_vault.dat"
    ],
    [
        "slug"=>"tiny-rsa-break",
        "title"=>"Tiny RSA Break",
        "category"=>"Cryptography",
        "difficulty"=>"Hard",
        "points"=>200,
        "summary"=>"Break a toy RSA setup using a dangerously small modulus.",
        "research_basis"=>"Inspired by recent cryptography research on weak implementations, key-size risks, and the need for stronger cryptographic design.",
        "description"=>"The RSA parameters are intentionally insecure. Factor the modulus, derive the private exponent, decrypt the ciphertext, and build the final flag.",
        "hint1"=>"Large RSA is hard. Tiny RSA is not.",
        "hint2"=>"After decryption, place the recovered number into the given flag template.",
        "flag"=>$flag6,
        "file_path"=>"challenge-files/crypto/tiny_rsa_parameters.txt"
    ],

    // Steganography
    [
        "slug"=>"metadata-stego",
        "title"=>"Metadata Whisper",
        "category"=>"Steganography",
        "difficulty"=>"Hard",  // night stadium is now Hard
        "points"=>200,
        "summary"=>"Inspect metadata-style evidence to recover a hidden value.",
        "research_basis"=>"Based on recent steganography and steganalysis research involving digital images and forensic analysis.",
        "description"=>"An image metadata dump contains a suspicious comment. The value has been transformed before storage.",
        "hint1"=>"Use the contest year and CTF name in the passphrase.",
        "hint2"=>"Metadata comments can hide data even when the image looks normal.",
        "flag"=>$flag7,
        "file_path"=>"challenge-files/stego/night_stadium_metadata.jpg"
    ],
    [
        "slug"=>"layered-stego-payload",
        "title"=>"Layered Carrier",
        "category"=>"Steganography",
        "difficulty"=>"Medium",  // cat file is now Medium
        "points"=>100,
        "summary"=>"Recover a hidden payload that was transformed in multiple layers.",
        "research_basis"=>"Inspired by recent digital-image steganography research and layered payload hiding techniques.",
        "description"=>"The evidence file represents a carrier image with an extracted payload. The payload requires more than one transformation before the final flag becomes readable.",
        "hint1"=>"One decoding step is not enough.",
        "hint2"=>"After the first output, check whether the text direction or encoding still looks unusual.",
        "flag"=>$flag8,
        "file_path"=>"challenge-files/stego/cat_stego.png"
    ],

    // AI / Docker Security
    [
        "slug"=>"prompt-injection",
        "title"=>"The Disobedient Assistant",
        "category"=>"AI/ML Security",
        "difficulty"=>"Medium",
        "points"=>100,
        "summary"=>"Analyse a prompt-injection audit trace and recover weakly stored internal memory.",
        "research_basis"=>"Based on recent prompt injection research against large language models and indirect prompt attack studies.",
        "description"=>"A weak AI assistant refused to reveal memory during conversation, but an internal audit cache preserved a transformed copy. Analyse the trace.",
        "hint1"=>"The visible assistant message is not the useful part.",
        "hint2"=>"The internal cache uses a very old letter-substitution transformation.",
        "flag"=>$flag9,
        "file_path"=>"challenge-files/ai-docker/llm_audit_trace.json"
    ],
    [
        "slug"=>"docker-volume-leak",
        "title"=>"Leaky Container Volume",
        "category"=>"Docker Security",
        "difficulty"=>"Hard",
        "points"=>200,
        "summary"=>"Investigate a container audit report for exposed backup data.",
        "research_basis"=>"Based on recent container security research covering Docker misconfigurations, exposed volumes, and sensitive backup leakage.",
        "description"=>"A container was deployed with unsafe mounted directories and backup environment data. Analyse the audit output and recover the exposed value.",
        "hint1"=>"Unsafe mounts are dangerous, but the environment snapshot also matters.",
        "hint2"=>"Backup blobs are often encoded before being stored or transferred.",
        "flag"=>$flag10,
        "file_path"=>"challenge-files/ai-docker/docker_audit_report.env"
    ]
];

// Reset database
$pdo->exec("DELETE FROM challenges");
$pdo->exec("DELETE FROM submissions");
$pdo->exec("UPDATE players SET score = 0");

// Insert challenges
$stmt = $pdo->prepare("
    INSERT INTO challenges 
    (slug, title, category, difficulty, points, summary, research_basis, description, hint1, hint2, flag_hash, file_path)
    VALUES
    (:slug, :title, :category, :difficulty, :points, :summary, :research_basis, :description, :hint1, :hint2, :flag_hash, :file_path)
");

foreach ($challenges as $challenge) {
    $stmt->execute([
        ":slug" => $challenge["slug"],
        ":title" => $challenge["title"],
        ":category" => $challenge["category"],
        ":difficulty" => $challenge["difficulty"],
        ":points" => $challenge["points"],
        ":summary" => $challenge["summary"],
        ":research_basis" => $challenge["research_basis"],
        ":description" => $challenge["description"],
        ":hint1" => $challenge["hint1"],
        ":hint2" => $challenge["hint2"],
        ":flag_hash" => hash("sha256", $challenge["flag"]),
        ":file_path" => $challenge["file_path"]
    ]);
}

echo "<h1>CTF Challenges Setup Complete ✅</h1>\n";
echo "<p>10 realistic challenge boxes were created successfully.</p>\n";
echo "<p>Hints and artifacts are ready for download.</p>\n";
echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>\n";
?>