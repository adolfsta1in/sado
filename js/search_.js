      function fetch() {
        // GET SEARCH TERM 
        var data = new FormData();
        data.append('search', document.getElementById("search").value);
        data.append('ajax', 1);

        // AJAX SEARCH REQUEST
        var xhr = new XMLHttpRequest();
        xhr.open('POST', "2-search.php", true);
        xhr.onload = function () {
          if (this.status==200) {
            var results = JSON.parse(this.response),
                wrapper = document.getElementById("results");
            wrapper.innerHTML = "";
            if (results.length > 0) {
              document.getElementById('results').style.display = 'block';
              for(var res of results) {
                var line = document.createElement("div");
                line.innerHTML = "<a href='./" + res['table'] + ".php?id=" + res[`abbr`] + "'><div class='divext'>" + res['name'] + "</div></a>";
                wrapper.appendChild(line);
              }
            } else {
              document.getElementById('results').style.display = 'block';
              wrapper.innerHTML = "<div id='noResults'><a href='#'><div>по Вашему запросу ничего не найдено</div></a></div>";
              setTimeout(function(){ document.getElementById('noResults').style.display = 'none'; }, 5000); 
              
            }
          } else {
            alert("ERROR LOADING FILE!");
          }
        };
        xhr.send(data);
        return false;
      }