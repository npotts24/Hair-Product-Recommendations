  if (step > 0) { step--; render(); }
});
next.addEventListener("click", async () => {
  if (finished) { dialog.close(); return; }
  if (saving || answers[step] === null) return;
  if (step < quizData.length - 1) { step++; render(); return; }
  finished = true;
  saving = true;
  document.getElementById("progressText").textContent = "Quiz complete";
  title.textContent = "Your answers";
  options.replaceChildren();
  answers.forEach((answer, index) => {
    const line = document.createElement("p");
    line.textContent = quizData[index].question + " " + answer;
    options.append(line);
  });
  back.hidden = false;
  back.textContent = "Start again";
  back.disabled = true;
  next.textContent = "Done";
  status.textContent = "Saving answers…";
  try {
    const response = await fetch("save_quiz.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ answers })
    });
    const data = await response.json();
    status.textContent = response.ok && data.success ? "Quiz saved. Thank you!" : "Your answers are shown here, but could not be saved.";
  } catch {
    status.textContent = "Your answers are shown here, but could not be saved.";
  } finally {
    saving = false;
    back.disabled = false;
  }
});
openQuiz();
