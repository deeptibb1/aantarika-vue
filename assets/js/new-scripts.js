document.addEventListener("DOMContentLoaded", function () {
    const faqItems = document.querySelectorAll(".faq-singular");

    faqItems.forEach((item) => {
      const question = item.querySelector(".faq-question");
      const answer = item.querySelector(".faq-answer");

      // Initially hide all answers
      answer.style.display = "none";

      question.style.cursor = "pointer";

      question.addEventListener("click", () => {
        const isVisible = answer.style.display === "block";

        // Close all other answers
        faqItems.forEach((faq) => {
          faq.querySelector(".faq-answer").style.display = "none";
        });

        // Toggle current answer
        answer.style.display = isVisible ? "none" : "block";
      });
    });
  });