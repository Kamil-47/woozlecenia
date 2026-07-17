const validation = new window.JustValidate("#signup");

validation
  .addField("#name", [
    {
      rule: "required",
      errorMessage: "To pole jest wymagane",
    },
  ])
  .addField("#email", [
    {
      rule: "required",
    },
    {
      rule: "email",
    },
    {
      validator: (value) => () => {
        return fetch("validate-email.php?email=" + encodeURIComponent(value))
          .then(function (response) {
            return response.json();
          })
          .then(function (json) {
            console.log(json.available);
            return json.available;
          });
      },
      errorMessage: "Email przypisany do istniejącego konta",
    },
  ])
  .addField("#password", [
    {
      rule: "required",
      errorMessage: "To pole jest wymagane",
    },
    {
      rule: "password",
      errorMessage:
        "Hasło musi mieć przynajmniej 8 znaków, przynajmniej jedną literę oraz cyfrę",
    },
  ])
  .addField("#password_confirmation", [
    {
      validator: (value, fields) => {
        if (!fields["#password"]) {
          console.error("Pole #password nie zostało znalezione");
          return false;
        }
        return value === fields["#password"].elem.value;
      },
      errorMessage: "Hasła powinny być takie same",
    },
  ])
  .onSuccess((event) => {
    document.getElementById("signup").submit();
  });
