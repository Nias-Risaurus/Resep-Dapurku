<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'chef@dapurkita.test'],
            [
                'name' => 'Chef Dapur Kita',
                'password' => bcrypt('password'),
            ]
        );

        $recipes = [
            // ==================== MAKANAN BERAT / KULINER TRADISIONAL ====================
            [
                'title' => 'Rendang Daging Minang (Sumatra Barat)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/rendang.jpg',
                'description' => 'Mahakarya kuliner Minangkabau dari potongan daging sapi empuk yang dimasak perlahan bersama santan murni dan kelapa sangrai hingga bumbu menghitam gurih beraroma rempah.',
                'ingredients' => "1 kg daging sapi bagian sengkel/gandik, potong tebal melebar\n1 liter santan kental dari 3 butir kelapa tua\n1 liter santan encer\n2 lembar daun kunyit, simpulkan\n3 batang serai, memarkan\n5 lembar daun jeruk purut\n2 buah asam kandis\nBumbu halus: 15 butir bawang merah, 8 siung bawang putih, 150 gr cabai merah keriting, 3 cm jahe, 4 cm lengkuas, 1 sdm ketumbar bubuk, 1/2 sdt pala bubuk\n1 sdm garam kasar",
                'steps' => "1. Masak santan encer bersama bumbu halus, serai, daun kunyit, daun jeruk, dan asam kandis hingga mendidih dan berminyak.\n2. Masukkan potongan daging sapi, kecilkan api ke sedang-rendah.\n3. Masak sambil sesekali diaduk agar santan tidak pecah hingga kuah menyusut menjadi kalio (berwarna kecokelatan).\n4. Tuang santan kental, aduk perlahan secara berkala dengan api kecil sampai minyak kelapa keluar dan bumbu menggelap.\n5. Masak terus hingga rendang berwarna cokelat gelap pekat dan minyak terserap kembali ke bumbu. Angkat dan sajikan.",
                'cooking_time' => 180,
                'difficulty' => 'Sulit',
                'servings' => 6,
            ],
            [
                'title' => 'Rawon Daging Sapi (Jawa Timur)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/rawon.jpg',
                'description' => 'Sup daging sapi berkuah hitam pekat khas Jawa Timur dengan aroma kluwek yang gurih mantap, disajikan bersama sambal terasi pedas, telur asin, dan tauge pendek renyah.',
                'ingredients' => "500 gr daging sapi sandung lamur / sengkel, potong dadu\n5 buah kluwek tua berkualitas, rendam air hangat dan keruk isinya\n2 liter air bersih untuk kaldu\n2 batang serai, memarkan\n4 lembar daun jeruk purut\n2 lembar daun salam\n1 ruas lengkuas, memarkan\n6 siung bawang merah\n4 siung bawang putih\n3 butir kemiri sangrai\n1 sdm ketumbar bubuk\n1 sdt merica bubuk\n2 batang daun bawang, iris kasar\n1 sdm garam & 1 sdt gula pasir\nBahan pelengkap: tauge pendek segar, sambal terasi, telur asin, kerupuk udang",
                'steps' => "1. Rebus daging sapi dengan 2 liter air hingga empuk dan keluar kaldu gurihnya. Saring kaldu jika berbuih.\n2. Haluskan bawang merah, bawang putih, kemiri, ketumbar, merica, dan daging kluwek yang sudah lunak.\n3. Panaskan sedikit minyak, tumis bumbu halus bersama serai, daun salam, daun jeruk, dan lengkuas hingga matang harum dan berminyak.\n4. Masukkan tumisan bumbu ke dalam panci rebusan daging kaldu. Aduk rata.\n5. Bumbui dengan garam dan gula pasir. Masak dengan api kecil selama 30 menit agar bumbu kluwek meresap ke serat daging.\n6. Masukkan irisan daun bawang beberapa menit sebelum api dimatikan.\n7. Sajikan rawon hangat bersama taburan tauge pendek segar, telur asin, perasan jeruk nipis, dan sambal terasi.",
                'cooking_time' => 90,
                'difficulty' => 'Sedang',
                'servings' => 5,
            ],
            [
                'title' => 'Ayam Betutu Gilimanuk (Bali)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/betutu.jpg',
                'description' => 'Olahan ayam utuh khas Bali dengan limpahan bumbu base genep lengkap yang pedas, berempah kuat, dan dimasak perlahan hingga daging lembut meresap.',
                'ingredients' => "1 ekor ayam kampung muda utuh, belah bagian dada tidak putus\n1 ikat daun singkong muda, rebus dan peras\n3 batang serai, memarkan\n5 lembar daun jeruk, sobek-sobek\n2 lembar daun salam\nBumbu Base Genep (cincang kasar/ulek): 10 butir bawang merah, 6 siung bawang putih, 15 cabai rawit merah, 5 cabai merah besar, 4 cm lengkuas, 4 cm kencur, 3 cm kunyit bakar, 3 cm jahe, 4 butir kemiri sangrai, 1 sdm terasi bakar, 1 sdm ketumbar sangrai, 1 sdt merica hitam\n2 sdm minyak kelapa asli\n1 sdm garam & 1 sdt gula merah sisir\nDaun pisang secukupnya untuk membungkus",
                'steps' => "1. Tumis bumbu base genep dengan minyak kelapa bersama serai, daun salam, dan daun jeruk hingga harum matang.\n2. Ambil sepertiga bagian bumbu, campurkan dengan daun singkong rebus lalu masukkan ke dalam rongga perut ayam.\n3. Balurkan sisa bumbu ke seluruh permukaan tubuh ayam secara merata sambil dipijat-pijat.\n4. Bungkus ayam rapat dengan daun pisang (bisa dilapisi aluminium foil agar kaldu tidak bocor).\n5. Kukus ayam selama 60 menit dengan api sedang hingga daging empuk.\n6. Panggang sebentar di atas wajan/oven pada suhu 180°C selama 20 menit hingga aroma daun pisang terbakar harum dan bumbu mengental.\n7. Belah ayam dan sajikan bersama nasi putih hangat, sambal matah, dan kacang tanah goreng.",
                'cooking_time' => 120,
                'difficulty' => 'Sedang',
                'servings' => 5,
            ],
            [
                'title' => 'Coto Makassar (Sulawesi Selatan)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/coto.jpg',
                'description' => 'Kuliner legendaris Sulawesi Selatan dengan kuah kental gurih dari kaldu daging sapi, kacang tanah sangrai giling, dan racikan rempah istimewa.',
                'ingredients' => "500 gr daging sapi (sandung lamur atau paha)\n200 gr babat sapi atau hati, rebus terpisah\n150 gr kacang tanah, goreng lalu haluskan hingga lembut berminyak\n1.5 liter air cucian beras putih kedua (tajin) untuk kuah kental alami\n3 batang serai, memarkan\n4 lembar daun salam\n2 cm lengkuas, memarkan\nBumbu halus: 8 butir bawang merah, 5 siung bawang putih, 1 sdm ketumbar sangrai, 1 sdt jintan sangrai, 1/2 sdt merica butiran, 2 cm jahe, 1 sdm tauco manis\n1 sdm garam & 1 sdt kaldu sapi bubuk\nBahan pelengkap: ketupat/buras, irisan daun bawang, bawang goreng, perasan jeruk nipis, dan sambal tauco",
                'steps' => "1. Rebus daging sapi dan jeroan dalam air cucian beras bersama serai, daun salam, dan lengkuas sampai empuk. Angkat daging, tiriskan, lalu potong dadu.\n2. Tumis bumbu halus dengan sedikit minyak hingga harum matang dan tidak langu.\n3. Masukkan tumisan bumbu ke dalam panci kuah kaldu daging mendidih.\n4. Masukkan kacang tanah halus ke dalam kuah, aduk terus agar kuah menyatu kental dan gurih.\n5. Bumbui dengan garam dan kaldu bubuk, tes rasa hingga gurih berempah pas.\n6. Masukkan kembali potongan daging dan jeroan, didihkan dengan api kecil selama 15 menit.\n7. Tata potongan buras/ketupat di mangkuk, siram coto panas dengan daging melimpah, beri taburan daun bawang, bawang goreng, dan perasan jeruk nipis segar.",
                'cooking_time' => 90,
                'difficulty' => 'Sedang',
                'servings' => 6,
            ],
            [
                'title' => 'Papeda Ikan Kuah Kuning (Papua)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/papeda.jpg',
                'description' => 'Sajian otentik Indonesia Timur dari bubur sagu kenyal lembut disiram kuah ikan kakap kuning yang asam, segar, pedas, dan kaya aroma kemangi.',
                'ingredients' => "500 gr ikan kakap merah atau tongkol segar, bersihkan dan potong\n200 gr tepung sagu murni / tapioka\n800 ml air mendidih untuk menyiram sagu\n2 ikat daun kemangi segar, petik daunnya\n2 buah jeruk nipis, peras airnya\n2 batang serai, memarkan\n3 lembar daun salam\nBumbu halus ikan: 6 siung bawang merah, 3 siung bawang putih, 3 cm kunyit bakar, 2 cm jahe, 5 buah cabai rawit merah utuh\n1 sdm garam & 1/2 sdt gula pasir\n750 ml air untuk kuah ikan",
                'steps' => "1. Kuah Kuning: Tumis bumbu halus bersama serai dan daun salam hingga harum.\n2. Masukkan air dan didihkan. Tambahkan garam, gula, dan perasan jeruk nipis.\n3. Masukkan potongan ikan dan cabai rawit utuh. Masak dengan api sedang selama 12-15 menit hingga ikan matang lembut.\n4. Masukkan daun kemangi sesaat sebelum diangkat agar aroma tetap harum segar.\n5. Papeda: Larutkan tepung sagu dengan 150 ml air dingin dan sedikit garam di mangkuk tahan panas.\n6. Siram larutan sagu dengan 800 ml air mendidih sambil diaduk cepat memutar searah jarum jam hingga adonan berubah bening dan kenyal elastis.\n7. Sajikan papeda hangat dengan cara digulung menggunakan sepasang sumpit/garpu, lalu siram dengan kuah kuning dan potongan ikan segar.",
                'cooking_time' => 40,
                'difficulty' => 'Sedang',
                'servings' => 4,
            ],
            [
                'title' => 'Gudeg Komplit Khas Yogyakarta (D.I. Yogyakarta)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/gudeg.jpg',
                'description' => 'Kuliner legendaris nangka muda yang dimasak perlahan berjam-jam dengan santan, gula kelapa, dan rempah ketumbar hingga cokelat kemerahan manis gurih meresap, disajikan bersama telur pindang dan sambal krecek pedas.',
                'ingredients' => "1 kg nangka muda (gori) cincang kasar\n5 lembar daun jati (memberi warna merah alami)\n1.5 liter santan encer\n500 ml santan kental\n200 gr gula kelapa aren asli\n5 lembar daun salam\n4 cm lengkuas memarkan\n5 butir telur rebus kupas\n8 butir bawang merah\n5 siung bawang putih\n1 sdm ketumbar bubuk\n5 butir kemiri\n1 sdm garam kasar",
                'steps' => "1. Alasi dasar panci tebal dengan daun jati dan daun salam. Tata nangka muda, lengkuas, dan telur rebus.\n2. Haluskan bawang merah, bawang putih, kemiri, ketumbar, dan garam.\n3. Masukkan bumbu halus, gula kelapa aren, dan santan encer ke panci.\n4. Masak di atas api kecil tertutup selama 3-4 jam hingga kuah menyusut dan nangka berwarna merah kecokelatan.\n5. Tuang santan kental (areh), aduk perlahan, lalu masak kembali selama 1 jam dengan api sangat kecil hingga kuah kering berminyak manis legit.\n6. Sajikan hangat bersama sambal goreng krecek pedas dan nasi putih pulen.",
                'cooking_time' => 240,
                'difficulty' => 'Sedang',
                'servings' => 6,
            ],
            [
                'title' => 'Sate Lilit Ikan Khas Bali (Bali)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/sate_lilit.jpg',
                'description' => 'Sate khas Pulau Dewata dari cincangan daging ikan tenggiri lembut berbalut kelapa parut dan bumbu rempah base genep yang wangi, dililitkan pada batang serai segar lalu dibakar di atas arang.',
                'ingredients' => "500 gr daging ikan tenggiri cincang halus\n150 gr kelapa parut setengah tua kukus\n15 batang serai segar untuk tusuk sate\n50 ml santan kental\n6 butir bawang merah\n4 siung bawang putih\n3 cm kunyit bakar\n2 cm kencur\n2 cm lengkuas\n3 butir kemiri sangrai\n5 buah cabai rawit merah\n1 sdt terasi bakar\n1 sdt garam & 1 sdt gula merah",
                'steps' => "1. Haluskan bawang merah, bawang putih, kunyit, kencur, lengkuas, kemiri, cabai, dan terasi. Tumis sebentar hingga harum dan matang.\n2. Campurkan daging ikan cincang, kelapa parut, tumisan bumbu, santan kental, garam, dan gula merah ke dalam wadah. Aduk dan uleni hingga kalis kenyal.\n3. Ambil segenggam adonan (sekitar 30-40 gr), lilitkan dan padatkan pada ujung batang serai.\n4. Panaskan panggangan arang atau wajan grill anti lengket yang diolesi sedikit minyak kelapa.\n5. Bakar sate lilit sambil sesekali dibalik hingga matang merata, beraroma harum asap rempah, dan berwarna kuning kecokelatan.\n6. Sajikan sate lilit hangat bersama sambal matah Bali dan nasi campur.",
                'cooking_time' => 45,
                'difficulty' => 'Sedang',
                'servings' => 5,
            ],
            [
                'title' => 'Mie Aceh Kepiting Kuah Kental (Aceh)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/mie_aceh.jpg',
                'description' => 'Sajian mie kuning tebal berpadu kuah kari rempah pekat khas Serambi Mekkah dengan kepiting segar, kapulaga, jintan, disajikan bersama acar bawang merah dan emping melinjo.',
                'ingredients' => "400 gr mie kuning basah tebal (mie Aceh)\n2 ekor kepiting segar bersihkan dan belah dua\n100 gr tauge segar\n1 batang daun bawang iris\n1 buah tomat merah iris dadu\n500 ml kaldu sapi atau air\n3 sdm kecap manis\n1 sdm kecap asin\nBumbu kari Aceh: 6 butir bawang merah, 4 siung bawang putih, 6 buah cabai merah keriting, 4 buah cabai rawit, 3 butir kapulaga, 2 butir cengkeh, 1 sdm ketumbar, 1 sdt jintan, 2 cm jahe, 2 cm kunyit\nPelengkap: emping melinjo, acar bawang merah, irisan jeruk nipis",
                'steps' => "1. Haluskan semua bumbu kari Aceh hingga lembut beraroma harum.\n2. Tumis bumbu halus bersama potongan tomat dan daun bawang hingga wangi dan berminyak.\n3. Masukkan potongan kepiting segar, aduk hingga cangkang kepiting berubah warna kemerahan.\n4. Tuang air kaldu, beri kecap manis, kecap asin, dan garam. Masak hingga mendidih dan sari kepiting meresap ke dalam kuah kari kental.\n5. Masukkan mie kuning dan tauge segar. Aduk cepat di atas api besar selama 3-4 menit hingga mie meresap bumbu pekat.\n6. Angkat dan sajikan selagi panas mengepul dengan taburan emping renyah, acar bawang merah segar, dan perasan jeruk nipis.",
                'cooking_time' => 40,
                'difficulty' => 'Sedang',
                'servings' => 4,
            ],
            [
                'title' => 'Soto Betawi Kuah Susu Daging (DKI Jakarta)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/soto_betawi.jpg',
                'description' => 'Soto legendaris Batavia dengan kuah gurih berpadu santan dan susu sapi segar yang lembut berempah, dipadukan potongan daging sapi empuk, kentang goreng, dan emping melinjo.',
                'ingredients' => "500 gr daging sapi sengkel / sandung lamur rebus potong dadu\n500 ml susu sapi cair tawar (full cream)\n500 ml santan sedang\n1 liter air kaldu rebusan daging\n2 batang serai memarkan\n3 lembar daun salam\n4 lembar daun jeruk\n3 cm kayu manis\n3 butir cengkeh\nBumbu halus: 8 butir bawang merah, 5 siung bawang putih, 4 butir kemiri sangrai, 1 sdm ketumbar sangrai, 1/2 sdt jintan, 2 cm jahe, 1 sdt merica butiran, 1 sdm garam\nPelengkap: potongan kentang goreng, irisan tomat segar, emping melinjo, daun bawang, sambal rawit merah, perasan jeruk limau",
                'steps' => "1. Rebus daging sapi dengan rempah daun (serai, salam, daun jeruk, kayu manis, cengkeh) sampai empuk. Tiriskan daging lalu potong dadu.\n2. Tumis bumbu halus sampai harum matang dan wangi semerbak.\n3. Masukkan tumisan bumbu ke dalam panci kaldu daging mendidih.\n4. Tuang santan dan susu cair secara bertahap sambil diaduk perlahan di api sedang-kecil agar susu tidak pecah.\n5. Bumbui dengan garam dan kaldu bubuk, didihkan perlahan hingga kuah berwarna krem kekuningan harum legit.\n6. Tata daging sapi, kentang goreng, dan potongan tomat segar di mangkuk saji.\n7. Siram dengan kuah soto panas mengepul, taburi daun bawang, emping melinjo renyah, beri sambal dan kucuran jeruk limau.",
                'cooking_time' => 60,
                'difficulty' => 'Sedang',
                'servings' => 5,
            ],
            [
                'title' => 'Se\'i Sapi Asap Khas Rote (Nusa Tenggara Timur)',
                'category' => 'Makanan Berat',
                'image' => '/images/recipes/sei_sapi.jpg',
                'description' => 'Daging sapi iris tipis memanjang yang dimarinasi bumbu garam dan rempah, diasap perlahan di atas bara kayu kosambi hingga matang kering harum smoky, disajikan bersama sambal lu\'at pedas asam segar.',
                'ingredients' => "600 gr daging sapi has dalam/paha iris tipis memanjang\n1 sdm garam laut kasar\n1 sdt merica hitam bubuk\n1 sdt ketumbar bubuk\n4 siung bawang putih parut halus\nDaun kosambi segar (atau daun salam) untuk penutup asap\nSambal Lu'at: 15 cabai rawit merah, 5 butir bawang merah, 1 buah jeruk nipis, 1 lembar daun kemangi, 1 sdt garam\nPelengkap: tumis daun pepaya atau daun singkong bunga pepaya",
                'steps' => "1. Lumuri irisan daging sapi dengan parutan bawang putih, garam, merica, dan ketumbar bubuk. Diamkan di kulkas selama minimal 1 jam agar bumbu meresap.\n2. Siapkan panggangan pengasap dengan arang kayu. Letakkan daun kosambi/daun salam di atas bara arang untuk menciptakan asap wangi khas.\n3. Letakkan irisan daging di atas rak pemanggang di atas asap (bukan terkena api langsung).\n4. Asap daging selama 45-60 menit hingga daging matang perlahan, warna menjadi merah kecokelatan kering berkilau dan beraroma asap menggugah selera.\n5. Sambal Lu'at: Ulek kasar cabai rawit merah, bawang merah, garam, daun kemangi, dan beri perasan jeruk nipis segar.\n6. Iris tipis se'i sapi asap yang sudah matang, tumis sebentar dengan sedikit minyak jika ingin lebih garing.\n7. Sajikan se'i sapi hangat bersama sambal lu'at pedas asam dan tumisan daun singkong bunga pepaya.",
                'cooking_time' => 75,
                'difficulty' => 'Sedang',
                'servings' => 5,
            ],

            // ==================== JAJANAN TRADISIONAL ====================
            [
                'title' => 'Pempek Palembang Asli (Sumatra Selatan)',
                'category' => 'Jajanan',
                'image' => '/images/recipes/pempek.jpg',
                'description' => 'Camilan khas Palembang berupa pempek kapal selam dan lenjer dari ikan tenggiri segar yang kenyal lembut, disiram kuah cuko hitam pedas manis asam kental.',
                'ingredients' => "500 gr daging ikan tenggiri giling dingin segar\n350 gr tepung sagu / tapioka berkualitas\n300 ml air es batu\n1 sdm garam halus & 1 sdt kaldu jamur\n2 butir telur ayam (untuk isian kapal selam)\nKuah Cuko Hitam: 250 gr gula aren hitam Palembang, 500 ml air, 50 gr asam jawa matang, 8 siung bawang putih cincang halus, 15 buah cabai rawit hijau ulek halus, 1 sdt garam\nPelengkap: irisan mentimun segar & taburan bubuk ebi sangrai",
                'steps' => "1. Campurkan daging ikan tenggiri giling dengan air es dan garam, aduk searah jarum jam hingga adonan memadat kenyal.\n2. Masukkan tepung sagu bertahap dengan ujung jari lembut agar pempek tidak alot.\n3. Bentuk adonan menjadi lenjer memanjang dan kantung kapal selam yang diisi kuning telur lalu rekatkan rapat.\n4. Rebus di air mendidih yang diberi 1 sdm minyak sampai mengapung dan matang hingga ke dalam, tiriskan.\n5. Kuah Cuko: Didihkan air bersama gula aren hitam dan asam jawa. Masukkan ulekan cabai dan bawang putih, bumbui garam, masak hingga kental lalu saring.\n6. Goreng pempek di minyak panas hingga berkulit renyah keemasan, potong-potong, lalu sajikan dengan siraman cuko pekat dan timun.",
                'cooking_time' => 60,
                'difficulty' => 'Sedang',
                'servings' => 4,
            ],
            [
                'title' => 'Pisang Goreng Crispy Pontianak (Kalimantan Barat)',
                'category' => 'Jajanan',
                'image' => '/images/recipes/pisang_goreng.jpg',
                'description' => 'Jajanan jalanan legendaris khas Pontianak dari pisang kepok manis berbalut selimut kremesan sarang burung super renyah dan gurih tahan lama.',
                'ingredients' => "1 sisir pisang kepok matang pohon, belah bentuk kipas\n150 gr tepung beras\n30 gr tepung tapioka\n1 butir kuning telur\n1/2 sdt vanili bubuk\n250 ml air es\n1/2 sdt garam & 2 sdm gula pasir\nMinyak goreng melimpah untuk menggoreng\nTopping pilihan: keju parut, susu kental manis, atau saus srikaya pandan",
                'steps' => "1. Campur tepung beras, tepung tapioka, garam, gula, vanili, kuning telur, dan air es hingga adonan cair halus tanpa butiran.\n2. Panaskan minyak dalam jumlah banyak dengan wajan cekung di api sedang.\n3. Kucurkan adonan kremesan dari ketinggian 25 cm ke minyak panas hingga membentuk sarang buih keemasan di permukaan.\n4. Celupkan pisang kepok ke sisa adonan lalu letakkan di tengah sarang kremesan.\n5. Lipat kremesan ke arah tengah untuk menyelimuti pisang dengan rapi.\n6. Goreng hingga berwarna kuning keemasan garing, tiriskan minyaknya.\n7. Sajikan selagi hangat garing dengan selai srikaya atau taburan keju.",
                'cooking_time' => 30,
                'difficulty' => 'Mudah',
                'servings' => 4,
            ],
            [
                'title' => 'Klappertaart Panggang (Manado, Sulawesi Utara)',
                'category' => 'Jajanan',
                'image' => '/images/recipes/klappertaart.jpg',
                'description' => 'Kue pencuci mulut mewah perpaduan budaya Belanda dan Minahasa, bertekstur lembut lumer di lidah dengan gurihnya kelapa muda, kismis, kenari, dan wangi kayu manis.',
                'ingredients' => "2 butir kelapa muda, keruk dagingnya\n400 ml air kelapa murni\n500 ml susu cair full cream\n100 gr gula pasir\n50 gr tepung terigu serbaguna\n50 gr tepung maizena\n3 butir kuning telur, kocok lepas\n50 gr mentega cair\n1/2 sdt kayu manis bubuk\n50 gr kismis & 50 gr kenari/almond cincang sangrai\nTaburan atas: putih telur kocok kaku (meringue), bubuk kayu manis, dan kismis",
                'steps' => "1. Campurkan susu cair, air kelapa, tepung terigu, tepung maizena, dan gula pasir. Aduk rata dan saring.\n2. Masak adonan di atas api kecil sambil terus diaduk hingga mengental meletup-letup.\n3. Matikan api, masukkan mentega cair dan kuning telur kocok, aduk cepat hingga licin menyatu.\n4. Masukkan kerukan daging kelapa muda, kismis, kenari cincang, dan bubuk kayu manis. Aduk rata.\n5. Tuang adonan ke dalam pinggan tahan panas/aluminium foil cup.\n6. Beri topping kocokan putih telur kaku, taburi sedikit bubuk kayu manis dan kismis di atasnya.\n7. Panggang dalam oven bersuhu 170°C dengan metode au bain-marie (loyang diberi sedikit air) selama 30 menit hingga matang kecokelatan harum.",
                'cooking_time' => 50,
                'difficulty' => 'Sedang',
                'servings' => 6,
            ],
            [
                'title' => 'Klepon Gula Merah Pandan Suji (Jawa)',
                'category' => 'Jajanan',
                'image' => '/images/recipes/klepon.jpg',
                'description' => 'Jajanan pasar legendaris kenyal dari tepung ketan hijau pandan suji berbalut kelapa parut gurih, dengan ledakan manis legit gula aren cair di mulut saat digigit.',
                'ingredients' => "250 gr tepung ketan putih berkualitas\n50 gr tepung beras\n200 ml air hangat perasan daun pandan & suji alami\n1/4 sdt garam halus\n150 gr gula kelapa aren hitam sisir halus untuk isian\nTaburan kelapa: 1/2 butir kelapa setengah tua parut memanjang, 1/2 sdt garam, 1 lembar daun pandan dikukus 10 menit",
                'steps' => "1. Kukus kelapa parut yang sudah dicampur garam dan daun pandan selama 10 menit agar tidak cepat basi, angkat dan dinginkan.\n2. Campurkan tepung ketan, tepung beras, dan garam. Tuang air perasan pandan suji hangat sedikit demi sedikit sambil diuleni sampai kalis dan bisa dipulung.\n3. Ambil sejumput adonan (sekitar 15-20 gr), pipihkan di telapak tangan, beri isian sisiran gula aren di tengahnya.\n4. Rapatkan adonan dan bulatkan kembali hingga mulus rapat tanpa retakan agar gula tidak bocor saat direbus.\n5. Didihkan air di panci yang cukup banyak. Masukkan bulatan klepon ke dalam air mendidih.\n6. Masak sampai klepon mengapung ke permukaan tanda sudah matang kenyal sempurna. Angkat dan tiriskan sebentar.\n7. Gulingkan klepon hangat langsung di atas kelapa parut gurih hingga terbalut merata. Sajikan.",
                'cooking_time' => 30,
                'difficulty' => 'Mudah',
                'servings' => 5,
            ],
            [
                'title' => 'Kue Lumpur Kentang Pandan (Betawi / Jawa)',
                'category' => 'Jajanan',
                'image' => '/images/recipes/kue_lumpur.jpg',
                'description' => 'Kue basah tradisional bertekstur sangat lembut dan lumer di mulut, terbuat dari paduan kentang kukus lumat, santan gurih, aroma pandan wangi, dan hiasan kismis manis.',
                'ingredients' => "250 gr kentang kukus haluskan selagi hangat\n150 gr tepung terigu protein sedang\n125 gr gula pasir\n2 butir telur ayam\n50 gr mentega cairkan\n350 ml santan sedang matang\n50 ml jus pandan suji asli\n1/4 sdt vanili & 1/2 sdt garam\nTopping: kismis manis secukupnya",
                'steps' => "1. Blender kentang kukus halus bersama santan, jus pandan suji, dan gula pasir hingga lembut tidak bergerindil.\n2. Kocok telur dan garam dalam wadah hingga gula larut. Masukkan tepung terigu bergantian dengan campuran blender kentang santan, aduk rata dengan whisk.\n3. Tuang mentega cair dan vanili, aduk balik hingga adonan licin dan mengilap.\n4. Panaskan cetakan kue lumpur di atas api kecil, olesi tipis dengan mentega.\n5. Tuang adonan ke dalam lubang cetakan hingga 3/4 penuh. Tutup cetakan dan panggang selama 5 menit.\n6. Saat permukaan adonan mulai setengah matang mengeras, letakkan kismis di bagian tengah kue.\n7. Tutup kembali cetakan dan panggang hingga permukaan matang tidak lengket dan bagian bawah berwarna kuning keemasan. Angkat perlahan.",
                'cooking_time' => 35,
                'difficulty' => 'Mudah',
                'servings' => 6,
            ],
            [
                'title' => 'Lumpia Semarang Rebung Gurih (Jawa Tengah)',
                'category' => 'Jajanan',
                'image' => '/images/recipes/lumpia.jpg',
                'description' => 'Lumpia legendaris khas Semarang dengan kulit renyah garing berisi tumisan rebung manis gurih, udang cincang, dan telur, disajikan dengan saus kental cokelat bawang putih dan cabai rawit hijau.',
                'ingredients' => "15 lembar kulit lumpia siap pakai\n300 gr rebung muda iris korek api (rebus 2x buang aroma langu)\n150 gr udang kupas cincang kasar\n2 butir telur ayam orak-arik\n5 siung bawang putih cincang\n3 sdm kecap manis gurih\n1 sdm saus tiram\n1 sdt minyak wijen\n1 sdt garam & 1 sdt gula pasir\nMinyak untuk menggoreng\nSaus Bawang: 200 ml air, 50 gr gula merah, 2 siung bawang putih haluskan, 1 sdm tepung maizena larutkan dengan 2 sdm air\nPelengkap: daun bawang mini & cabai rawit hijau segar",
                'steps' => "1. Isian: Tumis bawang putih cincang hingga harum, masukkan udang cincang hingga berubah warna kemerahan.\n2. Masukkan rebung rebus dan telur orak-arik. Bumbui dengan kecap manis, saus tiram, minyak wijen, garam, dan gula. Masak di api besar hingga bumbu meresap dan isian kering tidak berair. Dinginkan.\n3. Ambil selembar kulit lumpia, letakkan 2 sdm isian rebung di pinggir, lipat sisi kiri dan kanan, lalu gulung rapat dan rekatkan ujungnya dengan larutan tepung terigu.\n4. Saus Kental: Rebus air bersama gula merah dan bawang putih halus sampai mendidih. Tuangkan larutan maizena, aduk cepat hingga meletup kental mengilap.\n5. Goreng lumpia dalam minyak banyak panas sedang hingga kuning keemasan renyah garing, tiriskan.\n6. Sajikan lumpia Semarang hangat bersama siraman saus kental manis gurih, daun bawang lokio, dan cabai rawit hijau.",
                'cooking_time' => 45,
                'difficulty' => 'Sedang',
                'servings' => 5,
            ],
            [
                'title' => 'Bika Ambon Kuning Khas Medan (Sumatra Utara)',
                'category' => 'Jajanan',
                'image' => '/images/recipes/bika_ambon.jpg',
                'description' => 'Kue tradisional kebanggaan Kota Medan berongga sarang semut sempurna, kenyal legit dengan harum daun jeruk purut, serai wangi, dan kunyit alami.',
                'ingredients' => "150 gr tepung tapioka / sagu tani berkualitas\n75 gr tepung terigu\n200 gr gula pasir\n5 butir kuning telur\n1 butir telur utuh\n350 ml santan kental dari 1 butir kelapa tua\n10 lembar daun jeruk buang tulang daun\n2 batang serai memarkan\n1 sdt kunyit bubuk alami\n1/4 sdt garam\nBiang Ragi: 1 sdt ragi instan (fermipan), 1 sdt gula pasir, 50 ml air hangat suam-suam kuku",
                'steps' => "1. Masak santan bersama daun jeruk, serai, kunyit bubuk, dan garam sambil diaduk hingga mendidih dan harum berminyak. Saring dan dinginkan.\n2. Campur bahan biang ragi, diamkan selama 10 menit hingga berbuih aktif.\n3. Kocok telur dan gula pasir dengan whisk hingga gula larut. Masukkan tepung tapioka dan terigu bergantian dengan santan rebus dingin, aduk rata.\n4. Masukkan biang ragi aktif, aduk hingga menjadi adonan cair licin. Tutup serbet bersih dan fermentasikan adonan selama 2-3 jam hingga berbuih banyak.\n5. Panaskan loyang persegi tebal yang diolesi minyak di atas kompor dengan alas plat besi di api sedang-rendah.\n6. Tuang adonan ke loyang panas. Panggang dengan tutup terbuka sampai muncul gelembung pori-pori sarang di permukaan dan adonan mengering.\n7. Tutup loyang sebentar di akhir atau masukkan oven pemanggang atas pada 180°C selama 5 menit hingga permukaan kuning keemasan. Potong-potong setelah dingin.",
                'cooking_time' => 70,
                'difficulty' => 'Sulit',
                'servings' => 6,
            ],
            [
                'title' => 'Jalangkote Khas Makassar (Sulawesi Selatan)',
                'category' => 'Jajanan',
                'image' => '/images/recipes/jalangkote.jpg',
                'description' => 'Pastel tradisional khas Makassar berkulit tipis renyah berlapis dengan isian tumisan wortel, kentang, tauge, soun, dan telur rebus, dinikmati bersama cocolan saus cuka cabai merah pedas asam segar.',
                'ingredients' => "Kulit: 250 gr tepung terigu protein sedang, 50 gr margarin lelehkan panas, 1/2 sdt garam, 100 ml air es\nIsian: 150 gr daging sapi cincang, 1 buah kentang potong dadu kecil rebus, 1 buah wortel potong dadu kecil, 50 gr soun rendam air potong pendek, 50 gr tauge, 2 butir telur rebus potong 6 bagian, 4 siung bawang putih & 3 butir bawang merah cincang, 1 batang seledri cincang, 1 sdt merica bubuk & 1 sdt garam\nSaus Cuka Cabe: 200 ml air, 10 buah cabai rawit merah, 3 siung bawang putih, 1 sdm cuka masak, 2 sdm gula pasir, 1/2 sdt garam",
                'steps' => "1. Kulit: Campur terigu dan garam. Tuang margarin panas, aduk dengan sendok hingga berbutir pasir. Masukkan air es sedikit demi sedikit, uleni ringan hingga menyatu (jangan terlalu diuleni agar renyah). Diamkan 20 menit.\n2. Isian: Tumis bawang merah dan putih hingga harum. Masukkan daging sapi cincang, kentang, wortel, dan soun. Bumbui garam, merica, dan seledri. Masak hingga matang kering tidak berair.\n3. Gilas tipis adonan kulit setebal 1-2 mm, cetak bulat diameter 10 cm.\n4. Beri 1 sdm isian tumisan dan 1 potong telur rebus di tengahnya. Lipat dua menjadi setengah lingkaran, tekan pinggirannya rapat-rapat lalu pilin bergelombang rapi khas jalangkote.\n5. Saus Cuka: Haluskan cabai rawit merah dan bawang putih. Rebus bersama air, gula, garam, dan cuka hingga mendidih pedas asam segar.\n6. Goreng jalangkote dalam minyak panas sedang sambil disiram-siram minyak ke permukaannya hingga timbul bentol-bentol renyah melepuh keemasan.\n7. Sajikan jalangkote panas garing dengan saus cuka cabai merah khas Makassar.",
                'cooking_time' => 50,
                'difficulty' => 'Sedang',
                'servings' => 5,
            ],

            // ==================== MINUMAN ====================
            [
                'title' => 'Es Pisang Ijo (Makassar, Sulawesi Selatan)',
                'category' => 'Minuman',
                'image' => '/images/recipes/es_pisang_ijo.jpg',
                'description' => 'Minuman penutup legendaris Makassar dari pisang raja manis berbalut dadar hijau aroma pandan, disajikan di atas bubur sumsum lembut dengan sirup merah DHT dan es serut dingin.',
                'ingredients' => "5 buah pisang raja matang, kukus berkulit selama 10 menit lalu kupas\n100 gr tepung beras\n50 gr tepung sagu / tapioka\n250 ml santan encer\n40 gr gula pasir\n50 ml air perasan daun pandan & suji alami\n1/4 sdt garam\nBubur Sumsum: 60 gr tepung beras, 600 ml santan sedang, 1 lembar daun pandan, 1/2 sdt garam\nPelengkap: sirup merah manis rasa pisang ambon (Sirup DHT), susu kental manis putih, dan es batu serut",
                'steps' => "1. Kulit Pisang Ijo: Campur tepung beras, sagu, santan, gula, garam, dan air pandan suji. Aduk rata lalu masak di api kecil hingga kalis menggumpal.\n2. Ambil selembar plastik yang diolesi sedikit minyak, pipihkan adonan kulit hijau, letakkan 1 buah pisang raja kukus di tengahnya.\n3. Gulung dan padatkan hingga pisang tertutup rapat oleh kulit hijau.\n4. Kukus pisang ijo selama 15 menit dengan api sedang. Angkat dan biarkan dingin, lalu potong-potong bulat tebal.\n5. Bubur Sumsum: Masak santan bersama tepung beras, garam, dan daun pandan sambil diaduk sampai mengental lembut meletup.\n6. Penyajian: Sendokkan bubur sumsum ke dalam mangkuk, tata potongan pisang ijo di atasnya.\n7. Beri es serut melimpah, tuangkan sirup merah manis dan kucuran susu kental manis dingin segar.",
                'cooking_time' => 45,
                'difficulty' => 'Sedang',
                'servings' => 5,
            ],
            [
                'title' => 'Wedang Jahe Uwuh (Imogiri, D.I. Yogyakarta)',
                'category' => 'Minuman',
                'image' => '/images/recipes/wedang_uwuh.jpg',
                'description' => 'Minuman seduhan herbal tradisional dari makam raja-raja Imogiri Yogyakarta, kaya akan serutan kayu secang merah, jahe bakar geprek, cengkeh, dan gula batu yang menghangatkan tubuh.',
                'ingredients' => "1 liter air bersih\n80 gr jahe emprit, bakar lalu geprek\n15 gr serutan kayu secang (memberi warna merah alami berkhasiat)\n2 batang serai, memarkan\n5 butir cengkeh\n3 butir kapulaga jawa, memarkan\n4 cm kayu manis\n2 lembar daun kayu manis kering\n2 lembar daun cengkeh kering\n80 gr gula batu asli",
                'steps' => "1. Bakar jahe di atas api kecil hingga harum mengering, lalu memarkan hingga pipih.\n2. Didihkan 1 liter air di dalam panci.\n3. Masukkan jahe bakar, serai memar, kayu manis, cengkeh, kapulaga, serutan kayu secang, serta daun rempah.\n4. Masak dengan api kecil selama 15 menit hingga aroma rempah keluar dan air berubah warna menjadi merah delima menyala.\n5. Masukkan gula batu ke dalam cangkir saji.\n6. Tuangkan seduhan rempah panas ke dalam cangkir, aduk hingga gula batu larut perlahan.\n7. Nikmati selagi hangat untuk meredakan pegal dan menyegarkan tubuh di malam hari.",
                'cooking_time' => 20,
                'difficulty' => 'Mudah',
                'servings' => 4,
            ],
            [
                'title' => 'Es Cendol Dawet Ayu (Jawa Tengah)',
                'category' => 'Minuman',
                'image' => '/images/recipes/es_cendol.jpg',
                'description' => 'Minuman pelepas dahaga legendaris Jawa Tengah dari butiran cendol pandan kenyal, santan kelapa gurih, kuah kinca gula merah nangka, dan es batu dingin.',
                'ingredients' => "Cendol Pandan: 100 gr tepung beras, 50 gr tepung sagu aren, 500 ml air perasan pandan & suji, 1/2 sdt garam, air es batu secukupnya dalam baskom\nKuah Kinca Gula: 250 gr gula kelapa aren asli, 150 ml air, 1 lembar daun pandan, 3 butir nangka matang potong dadu kecil\nKuah Santan: 500 ml santan dari 1 butir kelapa, 1/2 sdt garam, 2 lembar daun pandan, rebus hingga mendidih dan dinginkan\nEs batu serut secukupnya",
                'steps' => "1. Cendol: Campur tepung beras, sagu aren, air pandan, dan garam. Masak di api kecil sambil diaduk terus sampai adonan meletup mengilap dan kental berat.\n2. Siapkan baskom berisi air dingin dan es batu. Letakkan cetakan cendol berlubang di atas baskom.\n3. Tuang adonan panas ke cetakan, tekan-tekan dengan spatula hingga butiran cendol jatuh ke dalam air es membeku kenyal. Tiriskan.\n4. Kinca Nangka: Masak gula merah, air, dan daun pandan sampai gula larut mengental. Masukkan potongan nangka harum, masak sebentar lalu dinginkan.\n5. Kuah Santan: Rebus santan bersama garam dan daun pandan sambil diaduk agar tidak pecah, lalu dinginkan.\n6. Penyajian: Tuang 2 sendok sayur kinca gula nangka ke dasar gelas.\n7. Masukkan cendol hijau kenyal, beri es batu serut, lalu siram dengan kuah santan gurih di atasnya.",
                'cooking_time' => 35,
                'difficulty' => 'Mudah',
                'servings' => 5,
            ],
        ];

        // Clean slate for seeded recipes
        Post::truncate();

        foreach ($recipes as $recipe) {
            Post::create(
                $recipe + ['user_id' => $user->id, 'content' => $recipe['description']]
            );
        }
    }
}
