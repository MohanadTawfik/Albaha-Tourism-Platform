/*=============== ADD SHADOW HEADER ===============*/
const shadowHeader = () => {
  const header = document.getElementById("header");
  // when the scroll is greater than 50 viewport height , add the shadow-header class to the header tag
  window.scrollY >= 50
    ? header.classList.add("shadow--header")
    : header.classList.remove("shadow--header");
};

window.addEventListener("scroll", shadowHeader);

/*=============== DROPDOWN ===============*/
document
  .querySelector(".dropdown> a.dropdown__toggle")
  .addEventListener("click", (e) => {
    e.preventDefault();
    e.target.classList.toggle("show");
    document
      .querySelector(`.${e.target.classList[0]}~.dropdown__menu`)
      .classList.toggle("show");
  });
