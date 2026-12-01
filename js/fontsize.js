document.addEventListener("DOMContentLoaded", function () {
    const fontSizeSelector = document.getElementById("fontSizeSelector");

    const savedFontSize = localStorage.getItem("preferredFontSize");
    if (savedFontSize) {
        document.body.classList.add(savedFontSize);
        if (fontSizeSelector) {
            fontSizeSelector.value = savedFontSize;
        }
    }

    if (fontSizeSelector) {
        fontSizeSelector.addEventListener("change", function () {
            document.body.classList.remove("font-small", "font-normal", "font-large", "font-xlarge");

            const selected = fontSizeSelector.value;
            document.body.classList.add(selected);

            localStorage.setItem("preferredFontSize", selected);
        });
    }
});
