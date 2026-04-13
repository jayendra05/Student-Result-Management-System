/*!
* Start Bootstrap - Full Width Pics v5.0.4 (https://startbootstrap.com/template/full-width-pics)
* Copyright 2013-2021 Start Bootstrap
* Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-full-width-pics/blob/master/LICENSE)
*/
document.addEventListener("DOMContentLoaded", function () {
  var body = document.body;
  var navbar = document.querySelector(".navbar");
  var hero = document.querySelector(".bg-image-full");
  var noticeItems = document.querySelectorAll("marquee li");
  var noticeLinks = document.querySelectorAll("marquee a");
  var activePath = window.location.pathname.split("/").pop() || "index.php";

  window.requestAnimationFrame(function () {
    body.classList.add("srms-loaded");
  });

  if (navbar) {
    var handleNavbarState = function () {
      navbar.classList.toggle("navbar-scrolled", window.scrollY > 24);
    };

    handleNavbarState();
    window.addEventListener("scroll", handleNavbarState, { passive: true });

    navbar.querySelectorAll(".nav-link").forEach(function (link) {
      var href = link.getAttribute("href");
      if (href === activePath) {
        link.classList.add("active");
      } else if (activePath === "index.php" && href === "#!") {
        link.classList.add("active");
      }
    });
  }

  if (hero) {
    var overlay = document.createElement("div");
    overlay.className = "hero-overlay";
    overlay.setAttribute("aria-hidden", "true");
    hero.appendChild(overlay);
  }

  noticeItems.forEach(function (item, index) {
    item.style.animationDelay = index * 90 + "ms";
  });

  noticeLinks.forEach(function (link) {
    link.addEventListener("focus", function () {
      var parent = link.closest("li");
      if (parent) {
        parent.style.transform = "translateY(-4px)";
      }
    });

    link.addEventListener("blur", function () {
      var parent = link.closest("li");
      if (parent) {
        parent.style.transform = "";
      }
    });
  });

  document.querySelectorAll("[data-counter]").forEach(function (counter) {
    var target = parseInt(counter.getAttribute("data-counter"), 10);
    if (Number.isNaN(target)) {
      return;
    }

    var duration = 1200;
    var start = 0;
    var startTime = null;

    var step = function (timestamp) {
      if (!startTime) {
        startTime = timestamp;
      }

      var progress = Math.min((timestamp - startTime) / duration, 1);
      var value = Math.floor(progress * (target - start) + start);
      counter.textContent = value.toLocaleString();

      if (progress < 1) {
        window.requestAnimationFrame(step);
      } else {
        counter.textContent = target.toLocaleString();
      }
    };

    window.requestAnimationFrame(step);
  });
});
