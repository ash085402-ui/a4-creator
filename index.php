<?php
$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
$galleryImages = [];

if (is_dir($uploadDirectory)) {
    foreach (glob($uploadDirectory . DIRECTORY_SEPARATOR . '*') ?: [] as $imagePath) {
        if (is_file($imagePath) && @getimagesize($imagePath) !== false) {
            $imageName = basename($imagePath);
            $galleryImages[$imageName] = 'uploads/' . rawurlencode($imageName);
        }
    }

}

$initialSlots = [
    'hero-photo' => '',
    'kumayri-photo' => is_file(__DIR__ . DIRECTORY_SEPARATOR . 'Նկար2.jpg') ? rawurlencode('Նկար2.jpg') : '',
    'vardanants-photo' => is_file(__DIR__ . DIRECTORY_SEPARATOR . 'Նկար3.jpg') ? rawurlencode('Նկար3.jpg') : '',
];

$slotLabels = [
    'hero-photo' => 'Գլխավոր լուսանկար',
];
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Living Memory</title>
    <link rel="stylesheet" href="index.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" crossorigin="anonymous"></script>
</head>
<body>
    <main class="page-stage">
        <article id="a4-paper" aria-label="The Living Memory թերթի էջ">
            <header class="newspaper-header">
                <div class="masthead">
                    <h1>THE LIVING MEMORY</h1>
                    <p>Կենդանի Հիշողությունը</p>
                </div>
                <div class="header-note">
                    <span>Հատուկ իրադարձություն</span>
                    <span>Գյումրիում բացահայտել է</span>
                    <strong>THE LIVING MEMORY</strong>
                </div>
            </header>

            <div class="newspaper-grid">
                <button class="photo-slot hero-slot" type="button" data-slot="hero-photo" aria-label="Գլխավոր լուսանկարը ընտրելու կամ վերբեռնելու համար սեղմել">
                    <img class="slot-image" src="<?= htmlspecialchars($initialSlots['hero-photo'], ENT_QUOTES, 'UTF-8') ?>" alt="Գյումրու գլխավոր լուսանկար" <?= $initialSlots['hero-photo'] === '' ? 'hidden' : '' ?>>
                    <span class="slot-placeholder" <?= $initialSlots['hero-photo'] !== '' ? 'hidden' : '' ?>>Գլխավոր լուսանկարի տեղ<br>Սեղմեք՝ ընտրելու կամ վերբեռնելու համար</span>
                </button>
                <h2 class="lead-headline">Բարի գալուստ Գյումրի՝ հայկական մշակույթի կենդանի ժառանգություն</h2>

                <section class="story-column vardanants-column">
                    <article class="story">
                        <h3>ՎԱՐԴԱՆԱՆՑ ՀՐԱՊԱՐԱԿ</h3>
                        <p>Վարդանանց հրապարակը քաղաքի սիրտն է՝ շրջապատված պատմական շենքերով ու Գյումրու առօրյայի աշխույժ ռիթմով։ Այստեղ անցյալն ու ներկան հանդիպում են ամեն քայլափոխի։</p>
                        <p>Հրապարակի ճարտարապետությունն ու հարակից փողոցները պատմում են քաղաքի դիմադրության, ստեղծագործ ոգու և հյուրընկալության մասին։</p>
                        <p>Հրապարակի կենտրոնում կանգնած արձանը հիշեցնում է Ավարայրի ճակատամարտի հերոսներին։ Շուրջը քաղաքի կարևոր կառույցներն են, սրճարաններն ու զբոսանքի համար սիրելի բաց տարածքները։</p>
                        <p>Տոնական օրերին հրապարակը լցվում է երաժշտությամբ, հանդիպումներով ու գյումրեցու ջերմ ժպիտով։ Այն քաղաքը ճանաչելու լավագույն մեկնարկային կետերից է։</p>
                        <p>Քաղաքի կենտրոնական այս տարածքը միավորում է հին Գյումրու հիշողությունն ու այսօրվա աշխույժ կյանքը։ Շրջապատող փողոցները տանում են դեպի թանգարաններ, արհեստանոցներ և մշակութային վայրեր։</p>
                        <p>Հրապարակը քաղաքի բնակիչների հանդիպման վայրն է։ Այստեղ կարելի է նստել շատրվանի մոտ, դիտել քաղաքի ճարտարապետությունը և զգալ Գյումրու հյուրընկալ մթնոլորտը։</p>
                    </article>
                    <div class="photo-frame article-photo">
                        <img class="slot-image" src="<?= htmlspecialchars($initialSlots['vardanants-photo'], ENT_QUOTES, 'UTF-8') ?>" alt="Վարդանանց հրապարակի տեսարան">
                    </div>
                </section>

                <section class="story-column marmashen-column">
                    <article class="story">
                        <h3>ՄԱՐՄԱՇԵՆԻ ՎԱՆԱԿԱՆ ՀԱՄԱԼԻՐ</h3>
                        <p>Մարմաշենի վանքը միջնադարյան ճարտարապետության նշանավոր հուշարձան է։ Կարմիր տուֆից կառուցված եկեղեցիները պահպանել են դարերի պատմությունն ու վարպետների ձեռագիրը։</p>
                        <p>Համալիրը շարունակում է գրավել այցելուներին իր խաղաղ միջավայրով, քանդակազարդ մանրամասներով և Ախուրյանի հովտի տեսարաններով։</p>
                        <p>Վանքի գլխավոր եկեղեցին կառուցվել է տասնմեկերորդ դարում։ Նրա համաչափ ծավալները, կամարներն ու զարդաքանդակները վկայում են ժամանակի ճարտարապետական բարձր դպրոցի մասին։</p>
                        <p>Գարնանն ու աշնանը շրջակա բնությունը համալիրին առանձնահատուկ գույներ է հաղորդում։ Այցելությունը հնարավորություն է տալիս միավորել պատմությունն ու բնության խաղաղությունը։</p>
                    </article>
                    <article class="story mher-story">
                        <h3>ՄՀԵՐ ՄԿՐՏՉՅԱՆԻ ՏՈՒՆ ԹԱՆԳԱՐԱՆ</h3>
                        <p>Սիրված դերասանի տուն-թանգարանը պահպանում է նրա կյանքի ու ստեղծագործական ուղու հիշողությունները։ Այցելուները ծանոթանում են մեծ արվեստագետի անձնական իրերին, լուսանկարներին և բեմական ժառանգությանը։</p>
                        <p>Թանգարանի սենյակներում վերակենդանանում են Ֆրունզիկ Մկրտչյանի դերերն ու հումորը՝ հիշեցնելով նրա բացառիկ տեղը հայկական մշակույթում։</p>
                        <p>Ցուցադրությունը պատմում է մանկության, ընտանիքի, թատրոնի և կինոյի տարիների մասին։ Նրա արվեստը շարունակում է միավորել սերունդներին։</p>
                    </article>
                </section>

                <section class="story-column right-column">
                    <article class="story side-story">
                        <h3>ԿՈՒՄԱՅՐԻ ՊԱՏՄԱԿԱՆ ԹԱՂԱՄԱՍ</h3>
                        <p>Կումայրիի փողոցներում պահպանվել են XIX–XX դարերի սև ու կարմիր տուֆակերտ շենքերը։ Պատշգամբները, դռներն ու քարե զարդաքանդակները քաղաքի պատմության կենդանի էջերն են։</p>
                        <p>Քայլելով հին թաղամասով՝ կարելի է զգալ Գյումրու վարպետների ձեռագիրը և քաղաքի յուրահատուկ բնավորությունը։</p>
                        <p>Հին փողոցների շարվածքը պահպանում է քաղաքի պատմական դիմագիծը։ Քարաշեն տները, ներքին բակերն ու փայտե պատշգամբները Գյումրու քաղաքային կյանքի առանձնահատուկ պատկերն են ստեղծում։</p>
                        <p>Թաղամասով զբոսնելիս աչքի են ընկնում դռների զարդանախշերը, տուֆի տարբեր երանգներն ու վարպետորեն մշակված քիվերը։ Այդ մանրամասները պատմում են քաղաքի արհեստների հարուստ ավանդույթի մասին։</p>
                        <p>Կումայրին բացահայտելու լավագույն ձևը նրա փողոցներով դանդաղ քայլելն է։ Յուրաքանչյուր բակ ու անկյուն իր պատմությունն ունի և հյուրին հրավիրում է ավելի մոտիկից ճանաչել քաղաքը։</p>
                        <p>Պատմական շենքերի պահպանությունն ու վերականգնումը կարևոր են, որպեսզի Գյումրու ճարտարապետական ժառանգությունը շարունակի ապրել և փոխանցվել հաջորդ սերունդներին։</p>
                    </article>
                    <div class="photo-frame article-photo right-photo">
                        <img class="slot-image" src="<?= htmlspecialchars($initialSlots['kumayri-photo'], ENT_QUOTES, 'UTF-8') ?>" alt="Կումայրիի պատմական թաղամաս">
                    </div>
                    <article class="story side-story aslamazyan-story">
                        <h3>ԱՍԼԱՄԱԶՅԱՆ ՔՈՒՅՐԵՐԻ ՊԱՏԿԵՐԱՍՐԱՀ</h3>
                        <p>Պատկերասրահում ներկայացված են Մարիամ և Երանուհի Ասլամազյանների ստեղծագործությունները։ Նրանց գույներով ու մանրամասներով հարուստ աշխատանքները բացահայտում են հայ արվեստի ինքնատիպ աշխարհը։</p>
                        <p>Նկարիչ քույրերի ժառանգությունն այսօր էլ ոգեշնչում է արվեստասերներին և այցելուներին։</p>
                        <p>Ցուցասրահներում կարելի է տեսնել գեղանկարչական ու գրաֆիկական աշխատանքներ, ինչպես նաև դեկորատիվ արվեստի նմուշներ։ Յուրաքանչյուր գործ առանձնանում է գունային հարուստ լուծումներով և մանրակրկիտ կատարմամբ։</p>
                        <p>Քույրերի ստեղծագործություններում հանդիպում են հայկական բնապատկերներ, դիմանկարներ և տարբեր մշակույթների պատկերներ։ Նրանց արվեստը միավորում է անձնական հիշողությունն ու լայն աշխարհայացքը։</p>
                    </article>
                </section>
            </div>
        </article>
    </main>
    <button class="paper-save-button" id="paperSaveButton" type="button" hidden>Պահպանել</button>
    <p class="paper-save-status" id="paperSaveStatus" role="status" aria-live="polite"></p>

    <dialog class="image-dialog" id="imageDialog" aria-labelledby="dialogTitle">
        <div class="dialog-header">
            <div>
                <p class="dialog-kicker">ՆԿԱՐԻ ԸՆՏՐՈՒԹՅՈՒՆ</p>
                <h2 id="dialogTitle">Տեղադրեք նկար</h2>
            </div>
            <button type="button" class="close-dialog" aria-label="Փակել">×</button>
        </div>
        <p class="dialog-help">Ընտրեք պատրաստի նկարը կամ վերբեռնեք նորը։</p>
        <div class="picker-gallery" id="pickerGallery">
            <?php foreach ($galleryImages as $imageName => $imageUrl): ?>
                <div class="picker-card" data-name="<?= htmlspecialchars($imageName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    <button class="picker-image" type="button" data-image="<?= htmlspecialchars($imageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" aria-label="Ընտրել <?= htmlspecialchars($imageName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> նկարը">
                        <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" alt="">
                        <span><?= htmlspecialchars($imageName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                    </button>
                    <button class="delete-image" type="button" data-name="<?= htmlspecialchars($imageName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" aria-label="Ջնջել <?= htmlspecialchars($imageName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> նկարը">Ջնջել</button>
                </div>
            <?php endforeach; ?>
            <p class="empty-picker" <?= $galleryImages !== [] ? 'hidden' : '' ?>>Պատկերասրահում նկարներ չկան։ Ընտրեք ֆայլ՝ նորը վերբեռնելու համար։</p>
        </div>
        <form id="uploadForm" action="upload.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="slot" id="uploadSlot" value="hero-photo">
            <label class="upload-label" for="imageInput">Ընտրել նոր նկար</label>
            <input type="file" id="imageInput" name="fileToUpload" accept="image/jpeg,image/png,image/gif,image/webp">
            <p class="upload-status" id="uploadStatus" role="status"></p>
        </form>
    </dialog>

    <dialog class="save-dialog" id="saveDialog" aria-labelledby="saveDialogTitle">
        <h2 id="saveDialogTitle">Ուզո՞ւմ եք պահպանել այդ նկարը</h2>
        <p>«Այո» ընտրելուց հետո կբացվի հեռախոսի համօգտագործման ցանկը․ ընտրեք «Գալերիա» կամ «Պահպանել պատկերներում»։ Նկարը նաև կմնա կայքի պատկերասրահում։</p>
        <p class="save-status" id="saveStatus" role="status" aria-live="polite"></p>
        <div class="save-actions">
            <button type="button" class="save-yes" id="saveYes">Այո</button>
            <button type="button" class="save-no" id="saveNo">Ոչ</button>
        </div>
    </dialog>

    <script>
        const imageDialog = document.getElementById('imageDialog');
        const saveDialog = document.getElementById('saveDialog');
        const paperSaveButton = document.getElementById('paperSaveButton');
        const paperSaveStatus = document.getElementById('paperSaveStatus');
        const imageInput = document.getElementById('imageInput');
        const uploadForm = document.getElementById('uploadForm');
        const uploadSlot = document.getElementById('uploadSlot');
        const uploadStatus = document.getElementById('uploadStatus');
        const dialogTitle = document.getElementById('dialogTitle');
        const emptyPicker = document.querySelector('.empty-picker');
        const saveStatus = document.getElementById('saveStatus');
        const slotLabels = <?= json_encode($slotLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        let activeSlot = 'hero-photo';
        let pendingImage = null;
        let saveButtonTimer = null;
        let previewObjectUrl = null;
        let preparedPaperCapture = null;

        async function capturePaperAsPng() {
            if (typeof window.html2canvas !== 'function') {
                throw new Error('Պահպանման գործիքը հասանելի չէ։ Ստուգեք ինտերնետային կապը և կրկին փորձեք։');
            }

            const paper = document.getElementById('a4-paper');
            await document.fonts.ready;
            await Promise.all([...paper.querySelectorAll('img')].map((image) => image.decode().catch(() => undefined)));
            const canvas = await window.html2canvas(paper, {
                backgroundColor: '#f7f3e9',
                scale: Math.max(2, window.devicePixelRatio || 1),
                useCORS: true,
                logging: false,
            });
            return new Promise((resolve, reject) => {
                canvas.toBlob((blob) => blob ? resolve(blob) : reject(new Error('Պատկերը ստեղծել չհաջողվեց։')), 'image/png');
            });
        }

        async function uploadPaperCapture(blob) {
            const formData = new FormData();
            formData.append('fileToUpload', blob, 'The-Living-Memory.png');
            formData.append('slot', 'hero-photo');
            const response = await fetch(uploadForm.action, {
                method: 'POST',
                body: formData,
                headers: { Accept: 'application/json' },
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'Թերթը պատկերասրահում պահպանել չհաջողվեց։');
            addSavedImage(result.name, result.url);
        }

        async function savePaperToDevice(blob) {
            const fileName = `The-Living-Memory-${new Date().toISOString().slice(0, 10)}.png`;
            const file = new File([blob], fileName, { type: 'image/png' });
            let supportsFileShare = false;

            try {
                supportsFileShare = typeof navigator.share === 'function'
                    && typeof navigator.canShare === 'function'
                    && navigator.canShare({ files: [file] });
            } catch {
                supportsFileShare = false;
            }

            if (supportsFileShare) {
                try {
                    await navigator.share({
                        files: [file],
                        title: 'The Living Memory',
                        text: 'Պահպանել նկարը հեռախոսի պատկերասրահում',
                    });
                    return 'shared';
                } catch (error) {
                    if (error.name === 'AbortError') return 'cancelled';
                }
            }

            const downloadUrl = URL.createObjectURL(blob);
            const downloadLink = document.createElement('a');
            downloadLink.href = downloadUrl;
            downloadLink.download = fileName;
            document.body.append(downloadLink);
            downloadLink.click();
            downloadLink.remove();
            window.setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
            return 'downloaded';
        }

        paperSaveButton.addEventListener('click', () => {
            if (paperSaveButton.disabled || paperSaveButton.hidden) return;
            saveStatus.textContent = '';
            saveDialog.showModal();
        });

        function putImageInSlot(slotName, source) {
            const slot = document.querySelector(`.photo-slot[data-slot="${slotName}"]`);
            if (!slot) return;
            const image = slot.querySelector('.slot-image');
            image.src = source;
            image.hidden = false;
            slot.querySelector('.slot-placeholder').hidden = true;
        }

        function queueImageForSave(image) {
            clearTimeout(saveButtonTimer);
            if (previewObjectUrl && previewObjectUrl !== image.previewUrl) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;
            }
            pendingImage = image;
            if (image.previewUrl) previewObjectUrl = image.previewUrl;
            putImageInSlot(activeSlot, image.url);
            preparedPaperCapture = capturePaperAsPng().catch((error) => {
                paperSaveStatus.textContent = error.message;
                return null;
            });
            paperSaveButton.dataset.imageReady = '';
            paperSaveButton.hidden = true;
            imageDialog.close();
            saveStatus.textContent = '';
            paperSaveStatus.textContent = '';
            saveButtonTimer = window.setTimeout(() => {
                if (pendingImage) {
                    paperSaveButton.dataset.imageReady = 'true';
                    paperSaveButton.hidden = false;
                    paperSaveStatus.textContent = 'Նկարը տեղադրված է․ սեղմեք «Պահպանել»՝ այն հաստատելու համար։';
                }
            }, 1000);
        }

        document.querySelectorAll('.photo-slot').forEach((slot) => {
            slot.addEventListener('click', () => {
                clearTimeout(saveButtonTimer);
                pendingImage = null;
                preparedPaperCapture = null;
                delete paperSaveButton.dataset.imageReady;
                paperSaveStatus.textContent = '';
                activeSlot = slot.dataset.slot;
                uploadSlot.value = activeSlot;
                dialogTitle.textContent = `Տեղադրեք նկար․ ${slotLabels[activeSlot]}`;
                uploadStatus.textContent = '';
                imageInput.value = '';
                const isPhoneLayout = window.matchMedia('(max-width: 680px), (pointer: coarse)').matches;
                if (isPhoneLayout) {
                    imageDialog.showModal();
                } else {
                    imageDialog.showModal();
                    imageInput.click();
                }
            });
        });

        document.querySelector('.close-dialog').addEventListener('click', () => imageDialog.close());
        imageDialog.addEventListener('click', (event) => {
            if (event.target === imageDialog) imageDialog.close();
        });

        document.querySelectorAll('.picker-image').forEach((choice) => {
            choice.addEventListener('click', () => {
                queueImageForSave({ type: 'saved', url: choice.dataset.image, name: choice.querySelector('span').textContent });
            });
        });

        async function deleteSavedImage(name, button) {
            button.disabled = true;
            try {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('name', name);
                const response = await fetch('upload.php', {
                    method: 'POST',
                    body: formData,
                    headers: { Accept: 'application/json' }
                });
                const result = await response.json();
                if (!response.ok || !result.success) throw new Error(result.message || 'Նկարը չհաջողվեց ջնջել։');

                document.querySelector(`.picker-card[data-name="${CSS.escape(name)}"]`)?.remove();
                const heroImage = document.querySelector('[data-slot="hero-photo"] .slot-image');
                if (heroImage.getAttribute('src') === result.url) {
                    heroImage.removeAttribute('src');
                    heroImage.hidden = true;
                    document.querySelector('.slot-placeholder').hidden = false;
                }
                emptyPicker.hidden = document.querySelectorAll('.picker-card').length !== 0;
            } catch (error) {
                uploadStatus.textContent = error.message;
                button.disabled = false;
            }
        }

        function addSavedImage(name, url) {
            const card = document.createElement('div');
            card.className = 'picker-card';
            card.dataset.name = name;

            const selectButton = document.createElement('button');
            selectButton.type = 'button';
            selectButton.className = 'picker-image';
            selectButton.dataset.image = url;
            selectButton.setAttribute('aria-label', `Ընտրել ${name} նկարը`);
            selectButton.innerHTML = '<img alt=""><span></span>';
            selectButton.querySelector('img').src = url;
            selectButton.querySelector('span').textContent = name;
            selectButton.addEventListener('click', () => {
                queueImageForSave({ type: 'saved', url, name });
            });

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'delete-image';
            deleteButton.dataset.name = name;
            deleteButton.textContent = 'Ջնջել';
            deleteButton.setAttribute('aria-label', `Ջնջել ${name} նկարը`);
            deleteButton.addEventListener('click', () => deleteSavedImage(name, deleteButton));

            card.append(selectButton, deleteButton);
            document.getElementById('pickerGallery').append(card);
            emptyPicker.hidden = true;
        }

        document.querySelectorAll('.delete-image').forEach((button) => {
            button.addEventListener('click', () => deleteSavedImage(button.dataset.name, button));
        });

        imageInput.addEventListener('cancel', () => imageDialog.close());

        async function uploadSelectedImage(file) {
            if (!file) throw new Error('Նկար ընտրված չէ։');
            uploadStatus.textContent = `${file.name} — վերբեռնվում է…`;

            const response = await fetch(uploadForm.action, {
                method: 'POST',
                body: new FormData(uploadForm),
                headers: { Accept: 'application/json' }
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'Վերբեռնումը չհաջողվեց։');

            putImageInSlot(activeSlot, result.url);
            addSavedImage(result.name, result.url);
            return result;
        }

        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (!file) return;

            const previewUrl = URL.createObjectURL(file);
            queueImageForSave({ type: 'file', file, name: file.name, url: previewUrl, previewUrl });
        });

        document.getElementById('saveYes').addEventListener('click', async () => {
            const yesButton = document.getElementById('saveYes');
            const noButton = document.getElementById('saveNo');
            yesButton.disabled = true;
            noButton.disabled = true;
            saveStatus.textContent = 'Նկարը պատրաստվում է հեռախոսի պատկերասրահին ուղարկելու համար…';

            try {
                const paperImage = await (preparedPaperCapture || capturePaperAsPng()) || await capturePaperAsPng();
                const deviceSave = savePaperToDevice(paperImage);
                const saveTasks = [uploadPaperCapture(paperImage)];
                if (pendingImage?.type === 'file') {
                    saveTasks.push(uploadSelectedImage(pendingImage.file));
                }
                const [deviceSaveResult] = await Promise.all([deviceSave, ...saveTasks]);
                pendingImage = null;
                preparedPaperCapture = null;
                delete paperSaveButton.dataset.imageReady;
                paperSaveButton.hidden = true;
                clearTimeout(saveButtonTimer);
                paperSaveStatus.textContent = '';
                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                    previewObjectUrl = null;
                }
                saveDialog.close();
                paperSaveStatus.textContent = deviceSaveResult === 'cancelled'
                    ? 'Հեռախոսի պատկերասրահ ուղարկումը չեղարկվեց․ նկարը պահպանված է կայքի պատկերասրահում։'
                    : deviceSaveResult === 'downloaded'
                        ? 'Նկարը ներբեռնվեց․ հեռախոսում այն կարող եք տեղափոխել «Գալերիա»։'
                        : 'Նկարը փոխանցվեց հեռախոսի ընտրված հավելվածին։';
            } catch (error) {
                saveStatus.textContent = error.message;
            } finally {
                yesButton.disabled = false;
                noButton.disabled = false;
            }
        });

        document.getElementById('saveNo').addEventListener('click', () => {
            pendingImage = null;
            preparedPaperCapture = null;
            delete paperSaveButton.dataset.imageReady;
            clearTimeout(saveButtonTimer);
            paperSaveStatus.textContent = '';
            saveDialog.close();
        });

    </script>
</body>
</html>
