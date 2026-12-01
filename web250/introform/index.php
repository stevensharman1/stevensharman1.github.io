
<?php
// Steven Sharman's Sneaky Snake - WEB250 Introduction Form

// Escape output to protect against HTML injection.
function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Default information from Steven's Introduction page.
$defaults = [
    'display_name' => "Steven 'Sneaky' Sharman | Sneaky Snake",
    'image' => '../images/steven_595x793.jpg',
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

// Load submitted information or use defaults.
$data = $defaults;
$courses = $defaultCourses;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($defaults as $field => $default) {
        $data[$field] = trim($_POST[$field] ?? '');
    }

    $courses = [];

    if (isset($_POST['course_name']) && is_array($_POST['course_name'])) {
        foreach ($_POST['course_name'] as $index => $name) {
            $name = trim($name);
            $reason = trim($_POST['course_reason'][$index] ?? '');
            $link = trim($_POST['course_link'][$index] ?? '');

            // Ignore completely empty course rows.
            if ($name !== '' || $reason !== '' || $link !== '') {
                $courses[] = [
                    'name' => $name,
                    'reason' => $reason,
                    'link' => $link
                ];
            }
        }
    }
}

// Display the generated introduction after submission.
$showOutput = $_SERVER['REQUEST_METHOD'] === 'POST'
    && !isset($_POST['edit']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Steven Sharman’s Sneaky Snake ✦ WEB250 ✦ Introduction Form</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../styles/default.css">
    <link rel="icon" href="../images/favicon.svg" type="image/svg+xml">
</head>

<body>

<header>
    <h1>Steven Sharman’s Sneaky Snake ✦ WEB250</h1>

    <img src="../images/favicon.svg" alt="Sneaky Snake logo" class="site-logo">

    <nav>
        <a href="../index.php">WEB250 Home</a>
    </nav>
</header>

<main>

<?php if ($showOutput): ?>

    <h2>Introduction</h2>

    <h6><?= clean($data['display_name']) ?></h6>

    <?php if ($data['image'] !== ''): ?>
        <figure>
            <img src="<?= clean($data['image']) ?>" alt="<?= clean($data['caption']) ?>">
            <?php if ($data['caption'] !== ''): ?>
                <figcaption><?= clean($data['caption']) ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; ?>

    <?php if ($data['greeting'] !== ''): ?>
        <p><?= clean($data['greeting']) ?></p>
    <?php endif; ?>

    <ul>

        <?php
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
                    <strong><?= clean($label) ?>:</strong>
                    <?= clean($data[$field]) ?>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if (!empty($courses)): ?>
            <li>
                <strong>Courses I’m Taking, &amp; Why:</strong>

                <ol>
                    <?php foreach ($courses as $course): ?>
                        <li>
                            <strong>
                                <?php if ($course['link'] !== ''): ?>
                                    <a href="<?= clean($course['link']) ?>"><?= clean($course['name']) ?></a>
                                <?php else: ?>
                                    <?= clean($course['name']) ?>:
                                <?php endif; ?>
                            </strong>

                            <?php if ($course['reason'] !== ''): ?>
                                <?= clean($course['reason']) ?>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </li>
        <?php endif; ?>

        <?php if ($data['funny'] !== ''): ?>
            <li>
                <strong>Funny/Interesting Item to Remember Me By:</strong>
                <?= clean($data['funny']) ?>
            </li>
        <?php endif; ?>

    </ul>

    <?php if ($data['quote'] !== '' || $data['quote_author'] !== ''): ?>
        <blockquote>
            <?= clean($data['quote']) ?>

            <?php if ($data['quote_author'] !== ''): ?>
                <br>
                - <?= clean($data['quote_author']) ?>
            <?php endif; ?>
        </blockquote>
    <?php endif; ?>

    <form method="post" action="index.php">
        <?php foreach ($data as $field => $value): ?>
            <input type="hidden" name="<?= clean($field) ?>" value="<?= clean($value) ?>">
        <?php endforeach; ?>

        <?php foreach ($courses as $course): ?>
            <input type="hidden" name="course_name[]" value="<?= clean($course['name']) ?>">
            <input type="hidden" name="course_reason[]" value="<?= clean($course['reason']) ?>">
            <input type="hidden" name="course_link[]" value="<?= clean($course['link']) ?>">
        <?php endforeach; ?>

        <button type="submit" name="edit" value="1">Edit Information</button>
    </form>

<?php else: ?>

    <h2>Introduction Form</h2>

    <p>Complete the form below to generate an introduction page.</p>

    <form method="post" action="index.php" class="fizzbuzz-form">

        <h3>Personal Information</h3>

        <div class="form-row">
            <label>
                Display Name:
                <input type="text" name="display_name"
                    value="<?= clean($data['display_name']) ?>">
            </label>
        </div>

        <div class="form-row">
            <label>
                Image Path:
                <input type="text" name="image"
                    value="<?= clean($data['image']) ?>">
            </label>

            <label>
                Image Caption:
                <input type="text" name="caption"
                    value="<?= clean($data['caption']) ?>">
            </label>
        </div>

        <label>
            Introduction Paragraph:
            <textarea name="greeting" rows="4"><?= clean($data['greeting']) ?></textarea>
        </label>

        <h3>Background Information</h3>

        <div class="form-row">
            <label>
                Personal Background:
                <textarea name="personal" rows="3"><?= clean($data['personal']) ?></textarea>
            </label>

            <label>
                Professional Background:
                <textarea name="professional" rows="3"><?= clean($data['professional']) ?></textarea>
            </label>
        </div>

        <div class="form-row">
            <label>
                Academic Background:
                <textarea name="academic" rows="3"><?= clean($data['academic']) ?></textarea>
            </label>

            <label>
                Primary Work Computer:
                <input type="text" name="computer"
                    value="<?= clean($data['computer']) ?>">
            </label>
        </div>

        <div class="form-row">
            <label>
                Primary Work Location:
                <input type="text" name="location"
                    value="<?= clean($data['location']) ?>">
            </label>

            <label>
                Alternate Computer &amp; Location:
                <input type="text" name="alternate"
                    value="<?= clean($data['alternate']) ?>">
            </label>
        </div>

        <h3>Courses</h3>

        <div id="course-container">

            <?php foreach ($courses as $course): ?>
                <div class="course-entry">
                    <div class="form-row">
                        <label>
                            Course Name:
                            <input type="text" name="course_name[]"
                                value="<?= clean($course['name']) ?>">
                        </label>

                        <label>
                            Course Link (optional):
                            <input type="text" name="course_link[]"
                                value="<?= clean($course['link']) ?>">
                        </label>
                    </div>

                    <label>
                        Why are you taking this course?
                        <textarea name="course_reason[]" rows="2"><?= clean($course['reason']) ?></textarea>
                    </label>

                    <button type="button" onclick="this.closest('.course-entry').remove()">
                        Remove Course
                    </button>

                    <hr>
                </div>
            <?php endforeach; ?>

        </div>

        <button type="button" onclick="addCourse()">Add Another Course</button>

        <h3>Additional Information</h3>

        <label>
            Funny/Interesting Item to Remember Me By:
            <textarea name="funny" rows="3"><?= clean($data['funny']) ?></textarea>
        </label>

        <div class="form-row">
            <label>
                Favorite Quote:
                <input type="text" name="quote"
                    value="<?= clean($data['quote']) ?>">
            </label>

            <label>
                Quote Author:
                <input type="text" name="quote_author"
                    value="<?= clean($data['quote_author']) ?>">
            </label>
        </div>

        <button type="submit">Generate Introduction</button>

    </form>

<?php endif; ?>

</main>

<footer>
    <p>Designed by Sneaky Snake Productions</p>
    <p>Steven Sharman ©2026</p>
</footer>

<script>
// Add another course entry to the form.
function addCourse() {
    const container = document.getElementById('course-container');

    const course = document.createElement('div');
    course.className = 'course-entry';

    course.innerHTML = `
        <div class="form-row">
            <label>
                Course Name:
                <input type="text" name="course_name[]">
            </label>

            <label>
                Course Link (optional):
                <input type="text" name="course_link[]">
            </label>
        </div>

        <label>
            Why are you taking this course?
            <textarea name="course_reason[]" rows="2"></textarea>
        </label>

        <button type="button"
            onclick="this.closest('.course-entry').remove()">
            Remove Course
        </button>

        <hr>
    `;

    container.appendChild(course);
}
</script>

</body>
</html>

