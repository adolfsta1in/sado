document.getElementById("search").addEventListener("input", function() {
    if (this.value.length > 2) { // Only search if at least 3 characters are entered
        fetchResults(); {
    // GET SEARCH TERM
    var data = new FormData();
    data.append('search', document.getElementById("search").value);
    data.append('ajax', 1);

    // AJAX SEARCH REQUEST
    var xhr = new XMLHttpRequest();
    xhr.open('POST', "2-search.php", true);
    xhr.onload = function () {
        if (this.status == 200) {
            var wrapper = document.getElementById("results");
            wrapper.innerHTML = "";

            try {
                var results = JSON.parse(this.response);
            } catch (error) {
                console.error("Invalid JSON response", error);
                alert("Error processing search results.");
                return;
            }

            if (results.length > 0) {
                wrapper.style.display = 'block';
                for (var res of results) {
                    var line = document.createElement("div");
                    var link = document.createElement("a");
                    link.href = `./${encodeURIComponent(res['table'])}.php?id=${encodeURIComponent(res['abbr'])}`;
                    var divext = document.createElement("div");
                    divext.className = 'divext';
                    divext.textContent = res['name'];
                    link.appendChild(divext);
                    line.appendChild(link);
                    wrapper.appendChild(line);
                }
            } else {
                wrapper.style.display = 'block';
                var noResultsDiv = document.createElement("div");
                noResultsDiv.id = 'noResults';
                var noResultsLink = document.createElement("a");
                noResultsLink.href = '#';
                var noResultsText = document.createElement("div");
                noResultsText.textContent = "по Вашему запросу ничего не найдено";
                noResultsLink.appendChild(noResultsText);
                noResultsDiv.appendChild(noResultsLink);
                wrapper.appendChild(noResultsDiv);

                setTimeout(function () {
                    if (document.getElementById('noResults')) {
                        document.getElementById('noResults').style.display = 'none';
                    }
                }, 5000);
            }
        } else {
            alert("ERROR LOADING FILE!");
        }
    };

    xhr.send(data);
    return false;
}
}
});