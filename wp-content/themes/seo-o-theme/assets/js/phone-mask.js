/**
 * Маска для ввода номера телефона: +7 (999) 999-99-99
 */
(function () {
  const formatPhone = (value) => {
    const digits = value.replace(/\D/g, "").replace(/^8/, "7");
    let d = digits.startsWith("7") ? digits.slice(1) : digits;
    d = d.slice(0, 10);

    if (d.length === 0) return "+7 ";
    let formatted = "+7 (" + d.slice(0, 3);
    if (d.length >= 3) formatted += ") " + d.slice(3, 6);
    if (d.length >= 6) formatted += "-" + d.slice(6, 8);
    if (d.length >= 8) formatted += "-" + d.slice(8, 10);
    return formatted;
  };

  const handleInput = (e) => {
    const input = e.target;
    const cursorPos = input.selectionStart;
    const oldValue = input.value;
    const oldLength = oldValue.length;

    let digits = oldValue.replace(/\D/g, "");
    if (digits.startsWith("8")) digits = "7" + digits.slice(1);
    if (digits.startsWith("7")) digits = digits.slice(1);
    digits = digits.slice(0, 10);

    const formatted = formatPhone("7" + digits);
    input.value = formatted;

    const newLength = formatted.length;
    let newCursorPos = cursorPos + (newLength - oldLength);
    newCursorPos = Math.max(0, Math.min(newCursorPos, formatted.length));
    input.setSelectionRange(newCursorPos, newCursorPos);
  };

  const handleFocus = (e) => {
    const input = e.target;
    if (input.value === "" || input.value === "+7" || input.value === "+7 ") {
      input.value = "+7 ";
      input.setSelectionRange(4, 4);
    }
  };

  const handleKeydown = (e) => {
    const input = e.target;
    if (e.key === "Backspace" && input.value === "+7 ") {
      e.preventDefault();
      input.value = "";
    }
  };

  const handlePaste = (e) => {
    e.preventDefault();
    const pasted = (e.clipboardData || window.clipboardData).getData("text");
    const digits = pasted.replace(/\D/g, "");
    const input = e.target;
    let cleanDigits = digits.startsWith("8") ? "7" + digits.slice(1) : digits.startsWith("7") ? digits.slice(1) : digits;
    cleanDigits = cleanDigits.slice(0, 10);
    input.value = formatPhone("7" + cleanDigits);
  };

  const init = () => {
    const phoneInputs = document.querySelectorAll(
      'input[type="tel"][name="phone"], input[type="tel"][placeholder*="+7"], .promo-form input[type="tel"]'
    );
    phoneInputs.forEach((input) => {
      if (input.dataset.phoneMaskApplied) return;
      input.dataset.phoneMaskApplied = "1";
      input.setAttribute("placeholder", "+7 (999) 999-99-99");
      input.setAttribute("inputmode", "numeric");
      input.setAttribute("autocomplete", "tel");
      input.addEventListener("input", handleInput);
      input.addEventListener("focus", handleFocus);
      input.addEventListener("keydown", handleKeydown);
      input.addEventListener("paste", handlePaste);
      if (input.value) {
        input.value = formatPhone(input.value.replace(/\D/g, ""));
      }
    });
  };

  document.addEventListener("DOMContentLoaded", init);
  document.addEventListener("wpcf7mailsent", init);
  document.addEventListener("wpcf7invalid", init);
})();
