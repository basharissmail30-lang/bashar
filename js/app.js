function searchPlaces() {

    const input =
        document.getElementById("homeSearch");

    if (!input) {
        return;
    }

    const search =
        input.value.trim();

    if (search === "") {

        window.location.href =
            "places.html";

        return;
    }

    window.location.href =
        "places.html?q=" +
        encodeURIComponent(search);
}