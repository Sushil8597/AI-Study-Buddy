
async function generateAI() {

    const feature =
        document.getElementById("feature").value;

    const userInput =
        document.getElementById("userInput").value.trim();

    const result =
        document.getElementById("result");

    const button =
        document.getElementById("generateBtn");

    // Check empty input
    if (userInput === "") {
        result.textContent =
            "Please enter some notes or topic.";
        return;
    }

    // Check input length
    if (userInput.length > 12000) {
        result.textContent =
            "Input is too long. Maximum 12000 characters.";
        return;
    }

    button.disabled = true;
    button.textContent = "Generating...";

    result.textContent =
        "Please wait. AI is generating your answer...";

    try {

        const response = await fetch("generate.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                feature: feature,
                text: userInput
            })

        });

        const raw = await response.text();

console.log("PHP Response:", raw);

let data;

try {
    data = JSON.parse(raw);
} catch (error) {
    result.textContent =
        "PHP Error: " + raw;
    return;
}

        if (!response.ok) {
            throw new Error(
                data.error || "Something went wrong."
            );
        }

        result.textContent = data.answer;

    } catch (error) {

        result.textContent = "Error: " + error.message;

    } finally {

        button.disabled = false;
        button.textContent = "Generate Answer";

    }
}
