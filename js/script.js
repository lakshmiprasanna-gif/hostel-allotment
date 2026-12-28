$(function () {
  let fees = null;

  // Ajax: build the fee options from a JSON file
  $.getJSON("data/fees.json", function (data) {
    fees = data;
    $.each(data.room, function (name, cost) {
      $("#room").append($("<option>").val(name).text(name + " (₹" + cost.toLocaleString("en-IN") + ")"));
    });
    addChoices("#mess", "radio", "mess", data.mess);
    addChoices("#facility", "checkbox", "facility[]", data.facility);
  }).fail(function () {
    $(".fee").text("Could not load fees. Run the project through a PHP server.");
  });

  function addChoices(box, type, name, list) {
    $.each(list, function (item, cost) {
      const input = $("<input>", { type: type, name: name, value: item });
      $(box).append($("<label>").append(input, " " + item + " (₹" + cost.toLocaleString("en-IN") + ")"));
    });
  }

  // jQuery: update the fee instantly
  $("#hostelForm").on("change", "#room, #mess input, #facility input", function () {
    if (!fees) return;
    let total = fees.room[$("#room").val()] || 0;
    total += fees.mess[$("input[name=mess]:checked").val()] || 0;
    $("#facility input:checked").each(function () { total += fees.facility[this.value]; });
    $("#total").hide().text("₹" + total.toLocaleString("en-IN")).fadeIn();
  });

  function showError(id, message) {
    const field = $("#" + id);
    const holder = field.is(".group") ? field : field.closest("label");
    holder.addClass("invalid").append($("<span class='error'>").text(message).hide().slideDown());
  }

  $("#hostelForm").on("submit", function (e) {
    $(".error").remove();
    $(".invalid").removeClass("invalid");

    const required = ["name", "usn", "email", "phone", "password", "confirm", "dob", "branch",
                      "address", "gname", "relation", "gphone", "room", "joining"];
    required.forEach(function (id) {
      if (!$.trim($("#" + id).val())) showError(id, "Please fill this field.");
    });

    function check(id, ok, message) {
      if ($.trim($("#" + id).val()) && !ok($("#" + id).val().trim())) showError(id, message);
    }
    const now = new Date();
    const today = new Date(now - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    const latestDob = (Number(today.slice(0, 4)) - 16) + today.slice(4);

    check("email", v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v), "Enter a valid email.");
    check("phone", v => /^[6-9]\d{9}$/.test(v), "Enter a 10-digit mobile number.");
    check("gphone", v => /^[6-9]\d{9}$/.test(v) && v !== $("#phone").val().trim(),
          "Enter a 10-digit number different from yours.");
    check("password", v => v.length >= 8, "Use at least 8 characters.");
    check("confirm", v => v === $("#password").val().trim(), "Passwords do not match.");
    check("dob", v => v <= latestDob, "You must be at least 16 years old.");
    check("joining", v => v >= today, "Joining date cannot be in the past.");

    if (!$("input[name=gender]:checked").length) showError("gender", "Choose one.");
    if (!$("input[name=mess]:checked").length) showError("mess", "Choose one.");
    if (!$("#agree").is(":checked")) showError("agree", "Please accept the rules.");

    if ($(".error").length) {
      e.preventDefault();
      $(".invalid").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
    }
  });
});
