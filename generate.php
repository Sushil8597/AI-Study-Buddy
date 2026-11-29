
<?php

header("Content-Type: application/json");

// Demo Mode - No API key required

// Check request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "error" => "Invalid request method."
    ]);

    exit;
}

// Receive JSON input
$data = json_decode(
    file_get_contents("php://input"),
    true
);

// Get feature and text
$feature = $data["feature"] ?? "";
$text = trim($data["text"] ?? "");

// Check empty input
if ($text === "") {

    http_response_code(400);

    echo json_encode([
        "error" => "Please enter some notes or topic."
    ]);

    exit;
}

// Check input length
if (strlen($text) > 12000) {

    http_response_code(400);

    echo json_encode([
        "error" => "Input is too long."
    ]);

    exit;
}

// Demo feature responses
switch ($feature) {

    // 1. Summarize Notes
    case "summarize":

        $sentences = preg_split(
            '/(?<=[.!?])\s+|\R+/',
            $text
        );

        $sentences = array_filter(
            $sentences,
            function($sentence) {
                return trim($sentence) !== "";
            }
        );

        if (count($sentences) > 1) {

            $summary = array_slice($sentences, 0, 3);

            $answer = "DEMO MODE - NOTES SUMMARY\n\n";

            foreach ($summary as $point) {
                $answer .= "- " . trim($point) . "\n";
            }

        } else {

            $answer = "DEMO MODE - NOTES SUMMARY\n\n";
            $answer .= "Your entered topic is: " . $text . "\n\n";
            $answer .= "Please enter more detailed notes to demonstrate summarization.";
        }

        break;


    // 2. Generate Quiz
    case "quiz":

        $answer = "DEMO MODE - SAMPLE QUIZ\n\n";

        $answer .= "Topic: " . $text . "\n\n";

        $answer .= "Q1. Which topic did you enter?\n";
        $answer .= "Answer: " . $text . "\n\n";

        $answer .= "Q2. What should you do before answering questions?\n";
        $answer .= "Answer: Read and understand the study material.\n\n";

        $answer .= "Q3. Why are practice quizzes useful?\n";
        $answer .= "Answer: They help students test their understanding.\n\n";

        $answer .= "Note: These are demonstration questions, not AI-generated questions.";

        break;


    // 3. Explain Concept
    case "explain":

        $answer = "DEMO MODE - CONCEPT EXPLANATION\n\n";

        $answer .= "Selected Topic: " . $text . "\n\n";

        $answer .= "This feature is designed to explain difficult topics ";
        $answer .= "in simple language with examples.\n\n";

        $answer .= "Example:\n";
        $answer .= "An Operating System is system software that manages ";
        $answer .= "computer hardware and software.\n\n";

        $answer .= "Note: This is a predefined demonstration explanation, ";
        $answer .= "not a live AI response.";

        break;


    // 4. Improve Answer
    case "improve":

        $answer = "DEMO MODE - ANSWER IMPROVEMENT\n\n";

        $answer .= "Original Answer:\n";
        $answer .= $text . "\n\n";

        $answer .= "Suggestions:\n";
        $answer .= "1. Use correct grammar.\n";
        $answer .= "2. Write clear and meaningful sentences.\n";
        $answer .= "3. Include important points.\n";
        $answer .= "4. Add suitable examples.\n\n";

        $answer .= "Note: Automatic AI rewriting is unavailable in Demo Mode.";

        break;


    // Invalid feature
    default:

        http_response_code(400);

        echo json_encode([
            "error" => "Invalid feature selected."
        ]);

        exit;
}

// Return JSON response
echo json_encode([
    "answer" => $answer
]);

?>
