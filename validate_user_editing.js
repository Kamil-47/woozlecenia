const editUserValidator = new JustValidate("#edit_user");

editUserValidator
  .addField("#password", [
    {
      rule: "password",
      errorMessage:
        "Hasło musi mieć przynajmniej 8 znaków, przynajmniej jedną literę oraz cyfrę",
    },
  ])
  // .addField("#password_confirmation", [
  //   {
  //     validator: (value, fields) => {
  //       if (!fields["#password"]) {
  //         console.error("Pole #password nie zostało znalezione");
  //         return false;
  //       }
  //       return value === fields["#password"].elem.value;
  //     },
  //     errorMessage: "Hasła powinny być takie same",
  //   },
  // ])
  .onSuccess((event) => {
    document.getElementById("edit_user").submit();
  });
