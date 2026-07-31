function isMobile() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

if (isMobile()) {

}

if (!isMobile()) {

}

// Giving names to general elements
const toolsButtonEl = document.getElementById('toolsButton');

const mobileTools = document.getElementById('container2');

const rootEl = document.getElementById('roome');

const chordsPlaceElEl = document.getElementById('chords-place');
chordsPlaceElEl.textContent = 'АККОРДЫ:';

const filterSongsPlaceEl = document.getElementById('filter-songs');

document.getElementById('exitFilterSongSectionMobile').style.display = 'none';

// show and hide tools panel - desktop and mobile
toolsButtonEl.onclick = evt => {

    if (!isMobile()) {
        if (document.getElementById('toolsTable').classList.contains('tools_block')) {
            document.getElementById('toolsTable').classList.toggle('tools_block_visible');
        }
    }

    if (isMobile()) {
        mobileTools.style.display = 'block';
        toolsButtonEl.style.display = 'none';
        clearInterval(myVar);
        document.getElementById('scrollSpeedMobile').style.display = 'none';
    }
};

// hide mobile tools panel
if (isMobile()) {
    document.getElementById('exitIcon').onclick = () => {
        mobileTools.style.display = 'none';
        toolsButtonEl.style.display = 'block';
    }
}

// Scroll function desktop
let myVar;
const autoScrollDesk = document.getElementById('autoScrollPlay');
const stopScrollDesk = document.getElementById('autoScrollStop');

autoScrollDesk.onclick = evt => {
    clearInterval(myVar);
    myVar = setInterval(function () { window.scrollBy(0, 15); }, 1500);
};

stopScrollDesk.onclick = evt => {
    clearInterval(myVar);
};

// Scroll function mobile
if (isMobile()) {
    document.getElementById('speedIcon').onclick = () => {
        mobileTools.style.display = 'none';
        toolsButtonEl.style.display = 'block';
        document.getElementById('scrollSpeedMobile').style.display = 'block';

    }
    document.getElementById('autoScrollPlayMobileSlow').onclick = () => {
        clearInterval(myVar);
        myVar = setInterval(function () { window.scrollBy(0, 15); }, 2000);
    }

    document.getElementById('autoScrollPlayMobileNormal').onclick = () => {
        clearInterval(myVar);
        myVar = setInterval(function () { window.scrollBy(0, 15); }, 1500);
    }

    document.getElementById('autoScrollPlayMobileHigh').onclick = () => {
        clearInterval(myVar);
        myVar = setInterval(function () { window.scrollBy(0, 15); }, 1000);
    }

    document.getElementById('autoScrollStopMobile').onclick = () => {
        clearInterval(myVar);
    };
    document.getElementById('exitAutoScrollMobile').onclick = () => {
        clearInterval(myVar);
        document.getElementById('scrollSpeedMobile').style.display = 'none';
    }
}

// Change font size - General
let nextFont = 20;
const initialFont = '20px';

const textEl = document.getElementsByClassName('roometwo');
let i;
for (i = 0; i < textEl.length; i++) {
    textEl[i].style.fontSize = initialFont;
}

// Change font size - Desktop

const initialFontDesk = document.getElementById('initial_font');
const minusFontDesk = document.getElementById('font_size_minus');
const plusFontDesk = document.getElementById('font_size_plus');

plusFontDesk.onclick = evt => {
    nextFont++;
    let i;
    for (i = 0; i < textEl.length; i++) {
        textEl[i].style.fontSize = `${nextFont}px`;
    }
};

initialFontDesk.onclick = evt => {
    let i;
    for (i = 0; i < textEl.length; i++) {
        textEl[i].style.fontSize = initialFont;
    }
    nextFont = 20;
};

minusFontDesk.onclick = evt => {
    nextFont--;
    let i;
    for (i = 0; i < textEl.length; i++) {
        textEl[i].style.fontSize = `${nextFont}px`;
    }
};

// Change font size - Mobile
if (isMobile()) {
    let nextFont = 15;
const initialFont = '15px';

const textEl = document.getElementsByClassName('roometwo');
let i;
for (i = 0; i < textEl.length; i++) {
    textEl[i].style.fontSize = initialFont;
}

    document.getElementById('lupaIcon').onclick = () => {
        mobileTools.style.display = 'none';
        toolsButtonEl.style.display = 'block';
        document.getElementById('fontChangeMobile').style.display = 'block';
    }

    document.getElementById('initial_font_mobile').onclick = () => {
        let i;
        for (i = 0; i < textEl.length; i++) {
            textEl[i].style.fontSize = initialFont;
        }
        nextFont = 15;
    }

    document.getElementById('font_size_minus_mobile').onclick = () => {
        nextFont--;
        let i;
        for (i = 0; i < textEl.length; i++) {
            textEl[i].style.fontSize = `${nextFont}px`;
        }
    }

    document.getElementById('font_size_plus_mobile').onclick = () => {
        nextFont++;
        let i;
        for (i = 0; i < textEl.length; i++) {
            textEl[i].style.fontSize = `${nextFont}px`;
        }
    }

    document.getElementById('exitFontChangeMobile').onclick = () => {
        document.getElementById('fontChangeMobile').style.display = 'none';
    }



}

// Show chords - General
const chordListEl = document.createElement('div');
chordListEl.id = 'demo';
chordsPlaceElEl.appendChild(chordListEl);

// Create chords function
let activeChordsEl = 'current_lang';

function createChords() {

    document.getElementById("demo").innerHTML = '';
    let set = [];

    Array.from(document.querySelectorAll(`[id=${activeChordsEl}] span.c`)).forEach(myFunction);

    function myFunction(item) {
        set += item.textContent.replace('#', 'sh') + " ";
    }

    function removeDuplicateCharacters(string) {
        return string
            .split(' ')
            .filter(function (item, pos, self) {
                return self.indexOf(item) == pos;
            })
            .join(' ');
    }

    const myStr = removeDuplicateCharacters(set);
    const myWords = myStr.split(' ');
    let setOne = [];

    myWords.forEach(myNewFunction);

    function myNewFunction(item) {
        setOne += "<img src='./img/chords/" + item + ".png' alt='" + item + "'>";
    }

    document.getElementById("demo").innerHTML = setOne;
};

//Show chords desktop
if (!isMobile()) {
    window.onload = () => {
        if (chordsPlaceElEl.classList.contains('OneClassChords')) {
            chordsPlaceElEl.classList.toggle('TwoClassChords');
        }
        createChords();
    }
}

//Show chords mobile
if (isMobile()) {

    document.getElementById('notesIcon').onclick = () => {
        if (chordsPlaceElEl.classList.contains('OneClassChords')) {
            chordsPlaceElEl.classList.toggle('TwoClassChords');
        }
        createChords();
        mobileTools.style.display = 'none';
    }

    chordsPlaceElEl.onclick = () => {
        if (chordsPlaceElEl.classList.contains('OneClassChords')) {
            chordsPlaceElEl.classList.toggle('TwoClassChords');
        }
        toolsButtonEl.style.display = 'block';
    }
}
// filter songs function
function displayRadioValue() {

    if (isMobile()) {
        document.getElementById('filter-songs').style.display = 'none';
        toolsButtonEl.style.display = 'block';
        document.getElementById('exitFilterSongSectionMobile').style.display = 'none';
    }

    const ele = document.getElementsByName('lang');

    document.querySelector('[id="tajik_lang"]').style.display = 'none';
    document.querySelector('[id="russian_lang"]').style.display = 'none';
    document.querySelector('[id="english_lang"]').style.display = 'none';
    document.querySelector('[id="shugnoni_lang"]').style.display = 'none';
    document.querySelector('[id="farsi_lang"]').style.display = 'none';
    document.querySelector('[id="isk_lang"]').style.display = 'none';
    document.querySelector('[id="cyrilic_lang"]').style.display = 'none';
    document.querySelector('[id="latin_lang"]').style.display = 'none';
    document.querySelector('[id="current_lang"]').style.display = 'none';

    for (i = 0; i < ele.length; i++) {
        if (ele[i].checked) {
            if (ele[i].id === 'tajik') {
                document.querySelector('[id="tajik_lang"]').style.display = 'block';
                activeChordsEl = 'tajik_lang';
                document.getElementById("demo").textContent = '';
                createChords();
            }
            if (ele[i].id === 'russian') {
                document.querySelector('[id="russian_lang"]').style.display = 'block';
                activeChordsEl = 'russian_lang';
                document.getElementById("demo").textContent = '';
                createChords();
            }
            if (ele[i].id === 'english') {
                document.querySelector('[id="english_lang"]').style.display = 'block';
                activeChordsEl = 'english_lang';
                document.getElementById("demo").textContent = '';
                createChords();
            }
            if (ele[i].id === 'isk') {
                document.querySelector('[id="isk_lang"]').style.display = 'block';
                activeChordsEl = 'isk_lang';
                document.getElementById("demo").textContent = '';
                createChords();
            }
            if (ele[i].id === 'shugnoni') {
                document.querySelector('[id="shugnoni_lang"]').style.display = 'block';
                activeChordsEl = 'shugnoni_lang';
                document.getElementById("demo").textContent = '';
                createChords();
            }
            if (ele[i].id === 'farsi') {
                document.querySelector('[id="farsi_lang"]').style.display = 'block';
                activeChordsEl = 'farsi_lang';
                document.getElementById("demo").textContent = '';
                createChords();
            }
            if (ele[i].id === 'cyrilic') {
                document.querySelector('[id="cyrilic_lang"]').style.display = 'block';
                activeChordsEl = 'cyrilic_lang';
                document.getElementById("demo").textContent = '';
                createChords();
            }
            if (ele[i].id === 'latin') {
                document.querySelector('[id="latin_lang"]').style.display = 'block';
                activeChordsEl = 'latin_lang';
                document.getElementById("demo").textContent = '';
                createChords();
            }
        }
    }
}

if (isMobile()) {
    filterSongsPlaceEl.style.display = 'none';
    document.getElementById('translateIcon').onclick = () => {
        filterSongsPlaceEl.style.display = 'block';
        mobileTools.style.display = 'none';
        document.getElementById('exitFilterSongSectionMobile').style.display = 'block';
}
document.getElementById('exitFilterSongSectionMobile').onclick = () => {
    filterSongsPlaceEl.style.display = 'none';
    document.getElementById('exitFilterSongSectionMobile').style.display = 'none';
    toolsButtonEl.style.display = 'block';
}



}


// END OF ACTUAL CODE //
// BELOW IS SOME TRASH //
//TRASH WAS DELETED//
