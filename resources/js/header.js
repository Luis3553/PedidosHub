const userProfileIcon = document.getElementById("user-profile-icon");
const menuUser = document.getElementById("menu-user");
userProfileIcon.addEventListener("click", () => {
    menuUser.classList.toggle("hidden");
});

document.addEventListener("click", (event) => {
    if (
        !menuUser.contains(event.target) &&
        !userProfileIcon.contains(event.target)
    ) {
        menuUser.classList.add("hidden");
    }
});
