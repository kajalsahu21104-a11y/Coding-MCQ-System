<?php
include 'config.php';

// Create CODE-NOTES table
$sql_create_courses = "CREATE TABLE IF NOT EXISTS `CODE-NOTES` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    color VARCHAR(50),
    icon VARCHAR(100)
)";

if ($conn->query($sql_create_courses) === TRUE) {
    echo "Table CODE-NOTES created successfully<br>";
} else {
    echo "Error creating table CODE-NOTES: " . $conn->error . "<br>";
}

// Create CODE-NOTES_qun table
$sql_create_questions = "CREATE TABLE IF NOT EXISTS `CODE-NOTES_qun` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT,
    question TEXT NOT NULL,
    option1 VARCHAR(255),
    option2 VARCHAR(255),
    option3 VARCHAR(255),
    option4 VARCHAR(255),
    correct_option INT,
    FOREIGN KEY (course_id) REFERENCES `CODE-NOTES`(id)
)";

if ($conn->query($sql_create_questions) === TRUE) {
    echo "Table CODE-NOTES_qun created successfully<br>";
} else {
    echo "Error creating table CODE-NOTES_qun: " . $conn->error . "<br>";
}

// Insert courses
$courses = [
    ['React JS Quiz', 'blue-500', 'fab fa-react'],
    ['Node JS Quiz', 'green-500', 'fab fa-node-js'],
    ['Test Node', 'emerald-500', 'fas fa-flask'],
    ['Node JS Practice', 'teal-500', 'fas fa-code']
];

$course_ids = [];
foreach ($courses as $course) {
    $stmt = $conn->prepare("INSERT INTO `CODE-NOTES` (name, color, icon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $course[0], $course[1], $course[2]);
    if ($stmt->execute()) {
        $course_ids[] = $stmt->insert_id;
        echo "Course '{$course[0]}' inserted successfully<br>";
    } else {
        echo "Error inserting course '{$course[0]}': " . $stmt->error . "<br>";
    }
    $stmt->close();
}

// React JS Quiz questions
$react_questions = [
    ["React kya hai?", ["Framework","Library","Language","OS"], 1],
    ["JSX ka full form?", ["JavaScript XML","JSON","JS Extend","None"], 0],
    ["React kis company ne banaya?", ["Google","Facebook","Microsoft","Amazon"], 1],
    ["Component ka use?", ["Reuse","Speed","Design","All"], 3],
    ["useState kya hai?", ["Hook","Function","Library","API"], 0],
    ["Props ka use?", ["Data pass","CSS","Loop","None"], 0],
    ["Virtual DOM kis ka part?", ["Angular","Vue","React","Node"], 2],
    ["React file extension?", [".js",".jsx",".html",".react"], 1],
    ["useEffect ka use?", ["API Call","CSS","Loop","None"], 0],
    ["React me event kaise likhte?", ["onclick","onClick","click","event"], 1],
    ["React fast kyu hai?", ["Virtual DOM","HTML","CSS","JS"], 0],
    ["React me routing ke liye?", ["axios","redux","react-router","vite"], 2],
    ["Key prop use hota hai?", ["Form","List","Button","Input"], 1],
    ["Fragment ka use?", ["Extra div","Multiple elements","CSS","None"], 1],
    ["Controlled component?", ["State control","DOM","JS","None"], 0],
    ["React me hooks use kab?", ["Class","Function","Both","None"], 1],
    ["Default export ka syntax?", ["export","default","export default","module"], 2],
    ["React app start command?", ["npm run","npm start","node app","react start"], 1],
    ["State update ka method?", ["setState","update","change","None"], 0],
    ["React me single root element?", ["Yes","No","Optional","None"], 0]
];

// Node JS Quiz questions (same for Test Node and Node JS Practice)
$node_questions = [
    ["Node.js kya hai?", ["Framework","Runtime","Library","DB"], 1],
    ["Node kis language par based?", ["Java","Python","JS","C++"], 2],
    ["Node ka package manager?", ["pip","npm","yarn","both"], 3],
    ["Node single threaded hai?", ["Yes","No","Both","Depends"], 0],
    ["Server module?", ["fs","http","path","os"], 1],
    ["Event loop ka use?", ["Async","CSS","HTML","None"], 0],
    ["File read module?", ["http","fs","url","net"], 1],
    ["Express kya hai?", ["Language","Framework","DB","Tool"], 1],
    ["Non-blocking ka matlab?", ["Fast","Async","Slow","None"], 1],
    ["Environment variable?", ["env","process.env","node.env","sys"], 1],
    ["JSON full form?", ["Java Obj","JavaScript Object Notation","JS Online","None"], 1],
    ["Middleware kya karta?", ["Request handle","CSS","DB","None"], 0],
    ["Status code 200?", ["Error","Success","Redirect","Fail"], 1],
    ["REST API full form?", ["Remote","Representational State Transfer","Ready","None"], 1],
    ["npm init ka use?", ["Install","Create project","Run","Delete"], 1],
    ["Callback function?", ["Sync","Async","Loop","None"], 1],
    ["Node me import?", ["require","include","fetch","load"], 0],
    ["Default port?", ["80","3000","5000","8080"], 1],
    ["Node fast kyu?", ["V8","HTML","CSS","Server"], 0],
    ["Database support?", ["MySQL","MongoDB","Both","None"], 2]
];

// Insert questions for React JS Quiz
foreach ($react_questions as $q) {
    $stmt = $conn->prepare("INSERT INTO `CODE-NOTES_qun` (course_id, question, option1, option2, option3, option4, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssi", $course_ids[0], $q[0], $q[1][0], $q[1][1], $q[1][2], $q[1][3], $q[2]);
    if ($stmt->execute()) {
        echo "Question inserted for React JS Quiz<br>";
    } else {
        echo "Error inserting question: " . $stmt->error . "<br>";
    }
    $stmt->close();
}

// Insert questions for Node JS Quiz
foreach ($node_questions as $q) {
    $stmt = $conn->prepare("INSERT INTO `CODE-NOTES_qun` (course_id, question, option1, option2, option3, option4, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssi", $course_ids[1], $q[0], $q[1][0], $q[1][1], $q[1][2], $q[1][3], $q[2]);
    if ($stmt->execute()) {
        echo "Question inserted for Node JS Quiz<br>";
    } else {
        echo "Error inserting question: " . $stmt->error . "<br>";
    }
    $stmt->close();
}

// Insert questions for Test Node
foreach ($node_questions as $q) {
    $stmt = $conn->prepare("INSERT INTO `CODE-NOTES_qun` (course_id, question, option1, option2, option3, option4, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssi", $course_ids[2], $q[0], $q[1][0], $q[1][1], $q[1][2], $q[1][3], $q[2]);
    if ($stmt->execute()) {
        echo "Question inserted for Test Node<br>";
    } else {
        echo "Error inserting question: " . $stmt->error . "<br>";
    }
    $stmt->close();
}

// Insert questions for Node JS Practice
foreach ($node_questions as $q) {
    $stmt = $conn->prepare("INSERT INTO `CODE-NOTES_qun` (course_id, question, option1, option2, option3, option4, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssi", $course_ids[3], $q[0], $q[1][0], $q[1][1], $q[1][2], $q[1][3], $q[2]);
    if ($stmt->execute()) {
        echo "Question inserted for Node JS Practice<br>";
    } else {
        echo "Error inserting question: " . $stmt->error . "<br>";
    }
    $stmt->close();
}

$conn->close();
echo "Tables created and data inserted successfully.";
?>
