const form = document.getElementById("biodataForm");

function showError(input, message) {
    input.classList.add("error");
    input.classList.remove("success");
    const errorDiv = input.nextElementSibling;
    if (errorDiv) errorDiv.textContent = message;
    return false;
}

function showSuccess(input) {
    input.classList.remove("error");
    input.classList.add("success");
    const errorDiv = input.nextElementSibling;
    if (errorDiv) errorDiv.textContent = "";
    return true;
}


function checkLettersOnly(input, fieldName) {
    const value = input.value.trim();
    const re = /^[a-zA-Z\s]+$/;
    if (value === "") return showError(input, `${fieldName} is required`);
    if (!re.test(value)) return showError(input, `${fieldName} must contain letters and spaces only`);
    return showSuccess(input);
}

function checkLettersAndComma(input, fieldName) {
    const value = input.value.trim();
    const re = /^[a-zA-Z\s,]+$/;
    if (value === "") return showError(input, `${fieldName} is required`);
    if (!re.test(value)) return showError(input, `${fieldName} can only contain letters, spaces, and commas`);
    return showSuccess(input);
}

function checkAddress(input, fieldName) {
    const value = input.value.trim();
    const re = /^[a-zA-Z0-9\s,]+$/;
    if (value === "") return showError(input, `${fieldName} is required`);
    if (!re.test(value)) return showError(input, `${fieldName} can only contain letters, numbers, spaces, and commas`);
    return showSuccess(input);
}

function checkEmail(input) {
    const value = input.value.trim();
    const re = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
    if (value === "") return showError(input, "Email is required");
    if (!re.test(value)) return showError(input, "Enter a valid email");
    return showSuccess(input);
}

function checkPhone(input) {
    const value = input.value.trim();
    const re = /^[0-9]{11}$/;
    if (value === "") return showError(input, "Phone number is required");
    if (!re.test(value)) return showError(input, "Phone must be exactly 11 digits");
    return showSuccess(input);
}

function checkDifferentPhones(ownerInput, emergencyInput) {
    const ownerValue = ownerInput.value.trim();
    const emergencyValue = emergencyInput.value.trim();
    if (ownerValue !== "" && emergencyValue !== "" && ownerValue === emergencyValue) {
        return showError(emergencyInput, "Emergency contact number must be different from your phone");
    }
    return true;
}

function checkBirthdate(input) {
    if (input.value === "") return showError(input, "Birthdate is required");
    const today = new Date().toISOString().split("T")[0];
    if (input.value > today) return showError(input, "Birthdate cannot be in the future");
    return showSuccess(input);
}

function checkYear(input, fieldName) {
    const value = input.value.trim();
    const year = parseInt(value);
    const currentYear = new Date().getFullYear();
    if (value === "") return showError(input, `${fieldName} is required`);
    if (!/^\d{4}$/.test(value) || year > currentYear) return showError(input, `${fieldName} must be a valid past year`);
    return showSuccess(input);
}

function checkYearOrder(elemInput, highInput) {
    const elemYear = parseInt(elemInput.value.trim());
    const highYear = parseInt(highInput.value.trim());
    if (!elemInput.value.trim() || !highInput.value.trim()) return false;
    if (highYear < elemYear + 4) {
        return showError(highInput, "High School year must be at least 4 years after Elementary year");
    }
    return showSuccess(highInput);
}

function checkSelect(input, fieldName) {
    if (input.value.trim() === "") return showError(input, `${fieldName} is required`);
    return showSuccess(input);
}

function checkPhoto(input) {
    if (input.files.length === 0) {
        return showError(input, "Photo is required");
    }
    return showSuccess(input);
}


const fields = [
    {input: "firstname", func: checkLettersOnly, name: "First Name"},
    {input: "middlename", func: checkLettersOnly, name: "Middle Name"},
    {input: "lastname", func: checkLettersOnly, name: "Last Name"},
    {input: "birthplace", func: checkLettersAndComma, name: "Place of Birth"},
    {input: "nationality", func: checkLettersOnly, name: "Nationality"},
    {input: "religion", func: checkLettersOnly, name: "Religion"},
    {input: "address", func: checkAddress, name: "Address"},
    {input: "emergency_contact", func: checkLettersOnly, name: "Emergency Contact Person"},
    {input: "emergency_relation", func: checkLettersOnly, name: "Relationship"},
    {input: "elementary", func: checkLettersOnly, name: "Elementary School"},
    {input: "highschool", func: checkLettersOnly, name: "High School"},
    {input: "email", func: checkEmail},
    {input: "phone", func: checkPhone},
    {input: "emergency_phone", func: checkPhone},
    {input: "birthdate", func: checkBirthdate},
    {input: "elementary_year", func: checkYear, name: "Elementary Year"},
    {input: "highschool_year", func: checkYear, name: "High School Year"},
    {input: "gender", func: checkSelect, name: "Gender"},
    {input: "civil_status", func: checkSelect, name: "Civil Status"},
    {input: "profile_image", func: checkPhoto, name: "Photo"},
];


fields.forEach(f => {
    const elem = document.getElementById(f.input);
    if (!elem) return;
    const eventType = elem.tagName === "SELECT" || elem.type === "file" ? "change" : "input";
    elem.addEventListener(eventType, () => {
        f.func(elem, f.name);
        if (f.input === "highschool_year") {
            checkYearOrder(document.getElementById("elementary_year"), elem);
        }
        if (f.input === "phone" || f.input === "emergency_phone") {
            checkDifferentPhones(document.getElementById("phone"), document.getElementById("emergency_phone"));
        }
    });
});


const profileImageInput = document.getElementById("profile_image");
const previewImage = document.getElementById("previewImage");
if (profileImageInput) {
    profileImageInput.addEventListener("change", function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                previewImage.src = e.target.result;
                previewImage.style.display = "block";
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
}


window.addEventListener("DOMContentLoaded", () => {
    fields.forEach(f => {
        const elem = document.getElementById(f.input);
        if (!elem) return;
        f.func(elem, f.name);
    });
});


form.addEventListener("submit", function(e){
    e.preventDefault();
    let isValid = true;
    fields.forEach(f => {
        const elem = document.getElementById(f.input);
        if (!f.func(elem, f.name)) isValid = false;
        if (f.input === "highschool_year") {
            if (!checkYearOrder(document.getElementById("elementary_year"), elem)) isValid = false;
        }
    });
    const ownerPhone = document.getElementById("phone");
    const emergencyPhone = document.getElementById("emergency_phone");
    if (!checkDifferentPhones(ownerPhone, emergencyPhone)) isValid = false;
    if (isValid) form.submit();
});


const profileInput = document.getElementById("profile_image");
const preview = document.getElementById("preview");
const imageText = document.getElementById("imageText");

profileInput.addEventListener("change", function () {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = "block";
            imageText.style.display = "none"; 
        };
        reader.readAsDataURL(this.files[0]);
    }
});


