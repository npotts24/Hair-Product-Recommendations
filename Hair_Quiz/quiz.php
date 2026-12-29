    <a href="../Dashboard_Home/home.html">Home</a>
    <a href="quiz.php" aria-current="page">Hair Quiz</a>
    <a href="../product_catalog/index.php">Products</a>
    <a href="../SignUp_Login/login.html">Login</a>
    <a href="../SignUp_Login/signup.html">Sign Up</a>
  </nav>
  <main class="intro">
    <p class="eyebrow">Hair care</p>
    <h1>Hair Quiz</h1>
    <p>Answer a few questions about your hair.</p>
    <button type="button" id="openQuiz">Start quiz</button>
  </main>
  <dialog id="quizDialog" aria-labelledby="quizTitle">
    <div class="quiz-panel">
      <button type="button" id="closeQuiz" class="close" aria-label="Close quiz">×</button>
      <p class="eyebrow" id="progressText"></p>
      <div class="progress" aria-hidden="true"><div id="progressBar"></div></div>
      <h2 id="quizTitle"></h2>
      <div id="options"></div>
      <div class="actions">
        <button type="button" id="back" class="secondary">Back</button>
        <button type="button" id="next">Next</button>
      </div>
      <p id="status" role="status"></p>
    </div>
  </dialog>
  <script src="quiz.js"></script>
</body>
</html>

