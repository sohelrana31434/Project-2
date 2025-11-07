<?php
$questions = [
    [
        "question" => "What is the capital of France?",
        "options" => ["A) Paris", "B) Rome", "C) Madrid", "D) Berlin"],
        "answer" => "A"
    ],
    [
        "question" => "Which planet is known as the Red Planet?",
        "options" => ["A) Earth", "B) Mars", "C) Jupiter", "D) Saturn"],
        "answer" => "B"
    ],
    [
        "question" => "What is 5 + 3?",
        "options" => ["A) 5", "B) 6", "C) 8", "D) 10"],
        "answer" => "C"
    ]
];
$scores = [];
function getInput($prompt = "") {
    echo $prompt;
    $input = trim(fgets(STDIN));
    return strtoupper($input);
}
function startQuiz(&$questions, &$scores) {
    echo "\n====================\n";
    echo "      QUIZ STARTED\n";
    echo "====================\n";

    $score = 0;
    $total = count($questions);

    $i = 0;
    while ($i < $total) {
        $q = $questions[$i];
        echo "\nQuestion " . ($i + 1) . ": " . $q["question"] . "\n";
        foreach ($q["options"] as $option) {
            echo $option . "\n";
        }

        $answer = getInput("Your answer (A/B/C/D or Q to quit): ");

        if ($answer == "Q") {
            echo "\nExiting quiz early...\n";
            break;
        }

        if ($answer == $q["answer"]) {
            echo "✅ Correct!\n";
            $score++;
        } else {
            echo "❌ Incorrect. Correct answer: " . $q["answer"] . "\n";
        }

        $i++;
    }

    echo "\nYou scored $score out of $total.\n";
    $scores[] = $score;
    echo "Returning to main menu...\n";
}
function viewScores($scores) {
    echo "\n====================\n";
    echo "      QUIZ SCORES\n";
    echo "====================\n";

    if (count($scores) == 0) {
        echo "No scores recorded yet.\n";
    } else {
        $i = 0;
        while ($i < count($scores)) {
            echo "Attempt " . ($i + 1) . ": " . $scores[$i] . " points\n";
            $i++;
        }
    }
}
while (true) {
    echo "\n====================\n";
    echo "   QUIZ APPLICATION\n";
    echo "====================\n";
    echo "1) Start Quiz\n";
    echo "2) View Scores\n";
    echo "3) Exit\n";

    $choice = getInput("Choose an option (1-3): ");

    if ($choice == "1") {
        startQuiz($questions, $scores);
    } elseif ($choice == "2") {
        viewScores($scores);
    } elseif ($choice == "3") {
        echo "Goodbye!\n";
        exit;
    } else {
        echo "Invalid choice. Please try again.\n";
    }
}
?>
