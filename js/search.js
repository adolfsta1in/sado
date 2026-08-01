(function() {
    var searchInput = document.getElementById('search');
    var resultsWrapper = document.getElementById('results');
    var request = null;
    var timer = null;

    if (!searchInput || !resultsWrapper) {
        return;
    }

    function hideResults() {
        resultsWrapper.innerHTML = '';
        resultsWrapper.style.display = 'none';
    }

    function showMessage(message) {
        resultsWrapper.innerHTML = '';
        var item = document.createElement('div');
        item.className = 'divext';
        item.textContent = message;
        resultsWrapper.appendChild(item);
        resultsWrapper.style.display = 'block';
    }

    function renderResults(results) {
        resultsWrapper.innerHTML = '';

        if (!results.length) {
            showMessage('По вашему запросу ничего не найдено');
            return;
        }

        results.forEach(function(result) {
            var row = document.createElement('div');
            var link = document.createElement('a');
            var text = document.createElement('div');

            link.href = './' + encodeURIComponent(result.table) + '.php?id=' + encodeURIComponent(result.abbr);
            text.className = 'divext';
            text.textContent = result.name;
            link.appendChild(text);
            row.appendChild(link);
            resultsWrapper.appendChild(row);
        });

        resultsWrapper.style.display = 'block';
    }

    function runSearch(value) {
        if (request) {
            request.abort();
        }

        var data = new FormData();
        data.append('search', value);
        data.append('ajax', '1');

        request = new XMLHttpRequest();
        request.open('POST', '2-search.php', true);
        request.onload = function() {
            if (request.status < 200 || request.status >= 300) {
                showMessage('Поиск временно недоступен');
                return;
            }

            try {
                renderResults(JSON.parse(request.responseText));
            } catch (error) {
                showMessage('Поиск временно недоступен');
            }
        };
        request.onerror = function() {
            showMessage('Поиск временно недоступен');
        };
        request.send(data);
    }

    searchInput.addEventListener('input', function() {
        var value = searchInput.value.trim();
        window.clearTimeout(timer);

        if (value.length < 3) {
            if (request) {
                request.abort();
            }
            hideResults();
            return;
        }

        timer = window.setTimeout(function() {
            runSearch(value);
        }, 250);
    });

    document.addEventListener('click', function(event) {
        if (!resultsWrapper.contains(event.target) && event.target !== searchInput) {
            hideResults();
        }
    });
})();
