
<?php
/**
 * Steven Sharman's Sneaky Snake - WEB250 Introduction Form
 *
 * This page belongs to the main WEB250 website.
 * It uses the shared website branding, navigation, and stylesheet.
 */

// Escape output to prevent HTML injection.
function introClean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Check that a course link is safe to display.
function introSafeLink($link) {
    $link = trim($link);

    if ($link === '') {
        return '';
    }

    $scheme = parse_url($link, PHP_URL_SCHEME);

    if ($scheme !== null && !in_array(strtolower($scheme), ['http', 'https'])) {
        return '';
    }

    if (strpos($link, '//') === 0) {
        return '';
    }

    return $link;
}

// Default introduction information.
$defaults = [
    'first_name' => 'Steven',
    'last_name' => 'Sharman',
    'display_name' => "Steven 'Sneaky' Sharman | Sneaky Snake",

    'mascot_first_name' => 'Sneaky',
    'mascot_last_name' => 'Snake',

    'caption' => 'Steven Sharman - web250 Introduction',

    'greeting' => 'Hello, my name is Steven. I am currently taking my last few classes before I graduate with my associate’s degree. I moved to Charlotte four years ago for college. I currently work full-time as a Frozen/Dairy manager.',

    'personal' => 'I’ve lived all around the southern states, but I moved to Charlotte four years ago.',

    'professional' => 'I currently work full-time as a Frozen/Dairy manager.',

    'academic' => 'I graduate in December with my associate’s degree.',

    'computer' => 'IdeaPad Slim 3, Windows 11.',

    'location' => 'My desk in my apartment.',

    'alternate' => 'I can use my girlfriend’s computer if needed.',

    'funny' => 'I have a Pitbull Chihuahua Mix. He’s basically a 45 lb. Chihuahua with a boxy head.',

    'quote' => '“We are made of star-stuff.”',

    'quote_author' => 'Carl Sagan'
];

// Default profile image.
$defaultImage = '../images/steven_595x793.jpg';

// Default courses.
$defaultCourses = [
    [
        'name' => 'WEB250 - Database Driven Websites',
        'reason' => 'Needed for my program, and it sounded interesting.',
        'link' => '../index.php?page=contract'
    ],
    [
        'name' => 'CTS240 - Project Management',
        'reason' => 'Needed for my program, and project management is crucial in any field.',
        'link' => ''
    ],
    [
        'name' => 'CTI120 - Network & Security Foundations',
        'reason' => 'Needed for my program.',
        'link' => ''
    ]
];

// Initialize the form with default information.
$data = $defaults;
$data['image'] = $defaultImage;

$courses = $defaultCourses;
$errors = [];
$showOutput = false;

// Process submitted information.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve submitted personal information.
    foreach ($defaults as $field => $default) {
        $data[$field] = trim($_POST[$field] ?? $default);
    }

    // Keep the current image when editing or submitting the form.
    $currentImage = $_POST['current_image'] ?? $defaultImage;

    // Only accept the default image or previously uploaded images.
    if (
        $currentImage === $defaultImage ||
        preg_match(
            '~\A\.\./images/uploads/intro_[a-f0-9]+\.(jpg|png|gif|webp)\z~i',
            $currentImage
        )
    ) {
        $data['image'] = $currentImage;
    } else {
        $data['image'] = $defaultImage;
    }

    // Require the student's first and last name.
    if ($data['first_name'] === '' || $data['last_name'] === '') {
        $errors[] = 'Please enter your first and last name.';
    }

    // Require both mascot names.
    if (
        $data['mascot_first_name'] === '' ||
        $data['mascot_last_name'] === ''
    ) {
        $errors[] = 'Please enter both the first and last name of your mascot.';
    }

    // Compare the student's initials with the mascot's initials.
    if (
        $data['first_name'] !== '' &&
        $data['last_name'] !== '' &&
        $data['mascot_first_name'] !== '' &&
        $data['mascot_last_name'] !== ''
    ) {
        $studentFirst = strtoupper(substr($data['first_name'], 0, 1));
        $studentLast = strtoupper(substr($data['last_name'], 0, 1));

        $mascotFirst = strtoupper(substr($data['mascot_first_name'], 0, 1));
        $mascotLast = strtoupper(substr($data['mascot_last_name'], 0, 1));

        if (
            $studentFirst !== $mascotFirst ||
            $studentLast !== $mascotLast
        ) {
            $errors[] =
                'Your mascot initials must match your first and last initials. ' .
                'For example, Steven Sharman requires S.S. initials.';
        }
    }

    // Handle an optional uploaded profile image.
    if (
        isset($_FILES['profile_image']) &&
        $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        $upload = $_FILES['profile_image'];

        if ($upload['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was a problem uploading your image.';
        } elseif ($upload['size'] > 5242880) {
            $errors[] = 'Your image must be smaller than 5 MB.';
        } else {

            // Verify that the uploaded file is a valid image.
            $imageInfo = getimagesize($upload['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp'
            ];

            if (
                $imageInfo === false ||
                !isset($allowedTypes[$imageInfo['mime']])
            ) {
                $errors[] = 'Please upload a valid JPG, PNG, GIF, or WEBP image.';
            } else {

                // Save uploaded images in the website's shared images folder.
                $uploadDirectory = __DIR__ . '/../images/uploads/';

                // Create the upload folder if it does not already exist.
                if (
                    !is_dir($uploadDirectory) &&
                    !mkdir($uploadDirectory, 0755, true)
                ) {
                    $errors[] = 'The image upload directory could not be created.';
                } else {

                    // Generate a unique filename to avoid overwriting images.
                    $filename = 'intro_' .
                        bin2hex(random_bytes(8)) .
                        '.' . $allowedTypes[$imageInfo['mime']];

                    if (
                        move_uploaded_file(
                            $upload['tmp_name'],
                            $uploadDirectory . $filename
                        )
                    ) {
                        $data['image'] = '../images/uploads/' . $filename;
                    } else {
                        $errors[] = 'Your uploaded image could not be saved.';
                    }
                }
            }
        }
    }

    // Retrieve courses and ignore entries without a course name.
    $courses = [];

    if (
        isset($_POST['course_name']) &&
        is_array($_POST['course_name'])
    ) {
        foreach ($_POST['course_name'] as $index => $name) {

            $name = trim($name);

            $reason = trim($_POST['course_reason'][$index] ?? '');
            $link = trim($_POST['course_link'][$index] ?? '');

            // A course must have a name to appear in the introduction.
            if ($name !== '') {
                $courses[] = [
                    'name' => $name,
                    'reason' => $reason,
                    'link' => introSafeLink($link)
                ];
            }
        }
    }

    // Show the generated introduction when validation succeeds.
    $showOutput =
        !isset($_POST['edit']) &&
        empty($errors);
}

// Set the page heading and title to match the displayed h2.
$pageHeading = $showOutput ? 'Introduction' : 'Introduction Form';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Steven Sharman’s Sneaky Snake ✦ WEB250 ✦ <?= introClean($pageHeading) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Uses the same stylesheet as the main WEB250 website. -->
    <link rel="stylesheet" href="../styles/default.css">

    <link rel="icon" href="../images/favicon.svg" type="image/svg+xml">

    <style>
        /* Keeps uploaded introduction images responsive. */
        .intro-image {
            width: 300px;
            max-width: 100%;
            height: auto;
            display: block;
            margin: 15px auto;
        }

        /* Separates individual course entries for easier editing. */
        .course-entry {
            margin: 15px 0;
            padding: 12px;
            border: 1px solid #D8C8B8;
            border-radius: 5px;
        }

        /* Adds spacing between course fields. */
        .course-entry label {
            display: block;
            margin-bottom: 10px;
        }

        /* Makes text areas consistent with other form fields. */
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #D8C8B8;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
        }
    </style>

</head>

<body>

<header>

    <h1>Steven Sharman’s Sneaky Snake ✦ WEB250</h1>

    <img
        src="../images/favicon.svg"
        alt="Sneaky Snake logo"
        class="site-logo"
    >

    <!-- Provides the same navigation used by the other website pages. -->
    <nav>
        <a href="../index.php">Home</a> |

        <a href="index.php">Introduction Form</a> |

        <a href="../index.php?page=introduction">Introduction</a> |

        <a href="../index.php?page=contract">Contract</a> |

        <a href="../index.php?page=about">About</a> |

        <a href="../joyofphp/home.php">Sam's Used Cars</a> |

        <a href="../joyofphp/">Joy of PHP</a> |
    </nav>

</header>

<main>

<?php if ($showOutput): ?>

    <h2>Introduction</h2>

    <h6><?= introClean($data['display_name']) ?></h6>

    <!-- Displays the uploaded image or the default introduction image. -->
    <figure>

        <img
            src="<?= introClean($data['image']) ?>"
            alt="<?= introClean($data['caption']) ?>"
            class="intro-image"
        >

        <?php if ($data['caption'] !== ''): ?>

            <figcaption>
                <?= introClean($data['caption']) ?>
            </figcaption>

        <?php endif; ?>

    </figure>

    <?php if ($data['greeting'] !== ''): ?>

        <p><?= introClean($data['greeting']) ?></p>

    <?php endif; ?>

    <ul>

        <?php
        // Organizes background information into labeled list items.
        $backgroundFields = [
            'Personal Background' => 'personal',
            'Professional Background' => 'professional',
            'Academic Background' => 'academic',
            'Primary Work Computer' => 'computer',
            'Primary Work Location' => 'location',
            'Alternate Computer & Location' => 'alternate'
        ];
        ?>

        <?php foreach ($backgroundFields as $label => $field): ?>

            <?php if ($data[$field] !== ''): ?>

                <li>
                    <strong><?= introClean($label) ?>:</strong>
                    <?= introClean($data[$field]) ?>
                </li>

            <?php endif; ?>

        <?php endforeach; ?>

        <li>
            <strong>Mascot:</strong>
            <?= introClean($data['mascot_first_name']) ?>
            <?= introClean($data['mascot_last_name']) ?>
        </li>

        <?php if (!empty($courses)): ?>

            <li>

                <strong>Courses I’m Taking, & Why:</strong>

                <ol>

                    <?php foreach ($courses as $course): ?>

                        <li>

                            <strong>

                                <?php if ($course['link'] !== ''): ?>

                                    <a href="<?= introClean($course['link']) ?>">
                                        <?= introClean($course['name']) ?>
                                    </a>

                                <?php else: ?>

                                    <?= introClean($course['name']) ?>:

                                <?php endif; ?>

                            </strong>

                            <?php if ($course['reason'] !== ''): ?>

                                <?= introClean($course['reason']) ?>

                            <?php endif; ?>

                        </li>

                    <?php endforeach; ?>

                </ol>

            </li>

        <?php endif; ?>

        <?php if ($data['funny'] !== ''): ?>

            <li>

                <strong>Funny/Interesting Item to Remember Me By:</strong>

                <?= introClean($data['funny']) ?>

            </li>

        <?php endif; ?>

    </ul>

    <?php if ($data['quote'] !== '' || $data['quote_author'] !== ''): ?>

        <blockquote>

            <?= introClean($data['quote']) ?>

            <?php if ($data['quote_author'] !== ''): ?>

                <p>- <?= introClean($data['quote_author']) ?></p>

            <?php endif; ?>

        </blockquote>

    <?php endif; ?>

    <!-- Preserves all information when the visitor chooses to edit. -->
    <form method="post" action="index.php">

        <?php foreach ($data as $field => $value): ?>

            <?php if ($field !== 'image'): ?>

                <input
                    type="hidden"
                    name="<?= introClean($field) ?>"
                    value="<?= introClean($value) ?>"
                >

            <?php endif; ?>

        <?php endforeach; ?>

        <input
            type="hidden"
            name="current_image"
            value="<?= introClean($data['image']) ?>"
        >

        <?php foreach ($courses as $course): ?>

            <input
                type="hidden"
                name="course_name[]"
                value="<?= introClean($course['name']) ?>"
            >

            <input
                type="hidden"
                name="course_reason[]"
                value="<?= introClean($course['reason']) ?>"
            >

            <input
                type="hidden"
                name="course_link[]"
                value="<?= introClean($course['link']) ?>"
            >

        <?php endforeach; ?>

        <button type="submit" name="edit" value="1">
            Edit Information
        </button>

    </form>

<?php else: ?>

    <h2>Introduction Form</h2>

    <p>
        Complete the form below to generate your introduction.
        Your mascot's initials must match your first and last initials.
    </p>

    <!-- Displays validation errors when submitted information is incorrect. -->
    <?php if (!empty($errors)): ?>

        <section class="message">

            <strong>Please correct the following:</strong>

            <ul>

                <?php foreach ($errors as $error): ?>

                    <li><?= introClean($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </section>

    <?php endif; ?>

    <!-- Multipart encoding is required for uploading an image file. -->
    <form
        method="post"
        action="index.php"
        enctype="multipart/form-data"
    >

        <h3>Personal Information</h3>

        <label>
            First Name:

            <input
                type="text"
                name="first_name"
                required
                value="<?= introClean($data['first_name']) ?>"
            >
        </label>

        <label>
            Last Name:

            <input
                type="text"
                name="last_name"
                required
                value="<?= introClean($data['last_name']) ?>"
            >
        </label>

        <label>
            Display Name:

            <input
                type="text"
                name="display_name"
                value="<?= introClean($data['display_name']) ?>"
            >
        </label>

        <h3>Mascot Information</h3>

        <label>
            Mascot First Name:

            <input
                type="text"
                name="mascot_first_name"
                required
                value="<?= introClean($data['mascot_first_name']) ?>"
            >
        </label>

        <label>
            Mascot Last Name:

            <input
                type="text"
                name="mascot_last_name"
                required
                value="<?= introClean($data['mascot_last_name']) ?>"
            >
        </label>

        <p>
            Your mascot's first and last initials must match your own.
            Steven Sharman requires S.S. initials, such as Sneaky Snake.
        </p>

        <h3>Introduction Image</h3>

        <p>
            Upload your own JPG, PNG, GIF, or WEBP image.
            If you do not upload one, your default introduction image
            will automatically be used.
        </p>

        <label>
            Choose an Image:

            <input
                type="file"
                name="profile_image"
                accept="image/jpeg,image/png,image/gif,image/webp"
            >
        </label>

        <input
            type="hidden"
            name="current_image"
            value="<?= introClean($data['image']) ?>"
        >

        <label>
            Image Caption:

            <input
                type="text"
                name="caption"
                value="<?= introClean($data['caption']) ?>"
            >
        </label>

        <h3>Introduction</h3>

        <label>
            Introduction Paragraph:

            <textarea name="greeting" rows="4"><?= introClean($data['greeting']) ?></textarea>
        </label>

        <h3>Background Information</h3>

        <label>
            Personal Background:

            <textarea name="personal" rows="3"><?= introClean($data['personal']) ?></textarea>
        </label>

        <label>
            Professional Background:

            <textarea name="professional" rows="3"><?= introClean($data['professional']) ?></textarea>
        </label>

        <label>
            Academic Background:

            <textarea name="academic" rows="3"><?= introClean($data['academic']) ?></textarea>
        </label>

        <label>
            Primary Work Computer:

            <input
                type="text"
                name="computer"
                value="<?= introClean($data['computer']) ?>"
            >
        </label>

        <label>
            Primary Work Location:

            <input
                type="text"
                name="location"
                value="<?= introClean($data['location']) ?>"
            >
        </label>

        <label>
            Alternate Computer & Location:

            <input
                type="text"
                name="alternate"
                value="<?= introClean($data['alternate']) ?>"
            >
        </label>

        <h3>Courses</h3>

        <p>
            Add your courses and explain why you are taking them.
            Empty course entries will not appear in the generated introduction.
        </p>

        <!-- Keeps all course entries organized in one container. -->
        <div id="course-container">

            <?php foreach ($courses as $course): ?>

                <div class="course-entry">

                    <label>
                        Course Name:

                        <input
                            type="text"
                            name="course_name[]"
                            value="<?= introClean($course['name']) ?>"
                        >
                    </label>

                    <label>
                        Course Link (optional):

                        <input
                            type="text"
                            name="course_link[]"
                            value="<?= introClean($course['link']) ?>"
                        >
                    </label>

                    <label>
                        Why are you taking this course?

                        <textarea
                            name="course_reason[]"
                            rows="2"
                        ><?= introClean($course['reason']) ?></textarea>
                    </label>

                    <button
                        type="button"
                        onclick="this.closest('.course-entry').remove()"
                    >
                        Remove Course
                    </button>

                    <hr>

                </div>

            <?php endforeach; ?>

        </div>

        <button type="button" onclick="addCourse()">
            Add Another Course
        </button>

        <h3>Additional Information</h3>

        <label>
            Funny/Interesting Item to Remember Me By:

            <textarea name="funny" rows="3"><?= introClean($data['funny']) ?></textarea>
        </label>

        <label>
            Favorite Quote:

            <input
                type="text"
                name="quote"
                value="<?= introClean($data['quote']) ?>"
            >
        </label>

        <label>
            Quote Author:

            <input
                type="text"
                name="quote_author"
                value="<?= introClean($data['quote_author']) ?>"
            >
        </label>

        <button type="submit">
            Generate Introduction
        </button>

    </form>

<?php endif; ?>

</main>

<footer>

    <p>Designed by Sneaky Snake Productions</p>

    <p>Sneakiest Snake Around</p>

    <p>Steven Sharman ©2026</p>

</footer>

<!-- Adds additional course fields without reloading the page. -->
<script>

function addCourse() {

    const container = document.getElementById('course-container');

    const course = document.createElement('div');

    course.className = 'course-entry';

    course.innerHTML = `
        <label>
            Course Name:
            <input type="text" name="course_name[]">
        </label>

        <label>
            Course Link (optional):
            <input type="text" name="course_link[]">
        </label>

        <label>
            Why are you taking this course?
            <textarea name="course_reason[]" rows="2"></textarea>
        </label>

        <button
            type="button"
            onclick="this.closest('.course-entry').remove()"
        >
            Remove Course
        </button>

        <hr>
    `;

    container.appendChild(course);
}

</script>

</body>
</html>
