<?php


class PhishingModel
{
    private array $onbellek = [];
    private $son_http_durum_kodu = 0;

    public function __construct(
        protected array $secenekler = []
    ) {
        $this->secenekler = array_merge([
            // Analiz ayarları
            'maks_yonlendirme' => 5,
            'zaman_asimi' => 15,
            'kullanici_araci' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',

            // Puan eşikleri
            'supheli_esik' => 30,
            'phishing_esik' => 70,

            // Özellik ağırlıkları
            'agirliklar' => [
                'alan_yasi' => -0.1,
                'ip_adresi' => 25,
                'punycode' => 15,
                'supheli_tld' => 15,
                'guvenilir_tld' => -10,
                'https_kullanimi' => -8,
                'yonlendirme_zinciri' => 12,
                'marka_benzerligi' => 18,
                'alan_popularitesi' => -5,
                'sertifika_gecerli' => -12,
                'url_uzunlugu' => 0.3,
                'entropi' => 8,
                'ozel_karakterler' => 0.8,
                'alt_alan_sayisi' => 8,
                'port_anomalisi' => 15,
                'idn_homograf' => 25,
                'yazim_hatasi' => 18,
                'kimlik_bilgisi_var' => 35,
                'at_sembolu_var' => 25,
                'ana_makine_uzunlugu' => 0.15,
                'yol_uzunlugu' => 0.15,
                'rakam_orani' => 8,
                'whois_bilgi_mevcut' => -5,
                'dns_kayit_sayisi' => -3,
                'supheli_karakter_var' => 25,
                'dns_basarisiz' => 10,
                'ssl_basarisiz' => 15,
                'http_basarisiz' => 5,
                'whois_basarisiz' => 5,
                'supheli_portlar_acik' => 20,
            ],

            // Listeler
            'supheli_tldler' => [
                'zip',
                'review',
                'tk',
                'ml',
                'gq',
                'cf',
                'ga',
                'top',
                'xyz',
                'club',
                'site',
                'online',
                'click',
                'link',
                'live',
                'stream',
                'webcam',
                'gdn',
                'fit',
                'work',
                'bid',
                'win',
                'vip',
                'date',
                'trade',
                'accountants',
                'download',
                'racing',
                'jetzt',
                'men',
                'loan',
                'ren',
                'mom',
                'party',
                'country',
                'city',
                'rest',
                'software',
                'support',
                'science',
                'space',
                'tech',
                'website',
                'news',
                'host',
                'store',
                'shop',
                'casino',
                'porn',
                'adult',
                'sex',
                'dating',
                'cam',
                'bonus',
                'free',
                'offer',
                'discount',
                'promo',
                'deal',
                'cheap',
                'lottery',
                'prize',
                'winner',
                'bitcoin',
                'crypto',
                'wallet',
                'token',
                'invest',
                'fund',
                'loan',
                'credit',
                'mortgage',
                'banking',
                'finance',
                'forex',
                'stocks',
                'trading'
            ],
            'guvenilir_tldler' => [
                'com',
                'org',
                'net',
                'edu',
                'gov',
                'mil',
                'int',
                'co',
                'io',
                'ai',
                'app',
                'dev',
                'me',
                'info',
                'biz',
                'name',
                'pro',
                'aero',
                'cat',
                'coop',
                'jobs',
                'museum',
                'travel',
                'mobi',
                'tel',
                'asia',
                'post',
                'xxx',
                'tech',
                'store',
                'shop',
                'online',
                'cloud',
                'media',
                'tv',
                'fm',
                'ac',
                'studio',
                'design',
                'solutions'
            ],
            'marka_anahtar_kelimeleri' => [
                // Finans ve bankacılık
                'paypal',
                'bank',
                'wellsfargo',
                'chase',
                'bankofamerica',
                'citi',
                'citiibank',
                'americanexpress',
                'amex',
                'visa',
                'mastercard',
                'discover',
                'stripe',
                'revolut',
                'skrill',
                'neteller',
                'payoneer',
                'alipay',
                'wechatpay',
                'venmo',
                'square',
                'n26',
                'monzo',
                'robinhood',
                'fidelity',
                'tdameritrade',
                'goldmansachs',
                'jpmorgan',
                'hsbc',
                'barclays',
                'ubs',
                'deutschebank',
                'capitalone',
                'interactivebrokers',
                'etrade',
                'sofi',
                'chime',
                'varomoney',
                'axosbank',
                'simplebank',
                'allybank',

                // Kripto ve blockchain
                'binance',
                'coinbase',
                'crypto',
                'bitcoin',
                'ethereum',
                'litecoin',
                'dogecoin',
                'solana',
                'cardano',
                'polkadot',
                'avalanche',
                'chainlink',
                'ripple',
                'stellar',
                'tron',
                'polygon',
                'uniswap',
                'sushiswap',
                'aave',
                'compound',
                'maker',
                'yearnfinance',
                'cryptoexchange',
                'wallet',
                'token',
                'nft',
                'defi',
                'staking',
                'stakingpool',
                'airdrops',
                'coin',
                'blockchain',
                'ledger',
                'trezor',
                'metamask',
                'phantom',
                'trustwallet',
                'cryptoapp',
                'bitpay',
                'coindesk',
                'coindollar',

                // Teknoloji ve yazılım
                'microsoft',
                'apple',
                'google',
                'facebook',
                'instagram',
                'linkedin',
                'twitter',
                'whatsapp',
                'telegram',
                'snapchat',
                'tiktok',
                'youtube',
                'spotify',
                'netflix',
                'adobe',
                'dropbox',
                'box',
                'icloud',
                'onedrive',
                'slack',
                'discord',
                'zoom',
                'skype',
                'teams',
                'notion',
                'jira',
                'asana',
                'trello',
                'figma',
                'canva',
                'wordpress',
                'wix',
                'shopify',
                'magento',
                'prestashop',
                'woocommerce',
                'github',
                'gitlab',
                'bitbucket',
                'docker',
                'kubernetes',
                'aws',
                'azure',
                'googlecloud',
                'cloudflare',
                'digitalocean',

                // E-ticaret
                'amazon',
                'ebay',
                'aliexpress',
                'mercadolibre',
                'rakuten',
                'etsy',
                'shopify',
                'bigcommerce',
                'opencart',
                'presta',
                'woocommerce',
                'squarespace',
                'wixshop',
                'flipkart',
                'lazada',
                'shopee',
                'gumtree',
                'craigslist',
                'wayfair',
                'target',
                'walmart',
                'bestbuy',
                'ikea',
                'costco',
                'newegg',
                'overstock',
                'asos',
                'zalando',
                'farfetch',
                'stockx',
                'depop',
                'grailed',

                // Hesap ve güvenlik terimleri
                'login',
                'signin',
                'verify',
                'security',
                'update',
                'account',
                'confirm',
                'validation',
                'authenticate',
                'password',
                'credential',
                'oauth',
                'sso',
                'authorize',
                'access',
                'identity',
                'profile',
                'settings',
                'preferences',
                'billing',
                'payment',
                'invoice',
                'transaction',
                'transfer',
                'money',
                'fund',
                'capital',
                'investment',
                'credit',
                'debit',
                'card',
                'wallet',
                'otp',
                'mfa',
                '2fa',
                'pin',
                'token',
                'session',
                'secure',
                'protection',
                'block',
                'unlock'
            ],
            'yaygin_yazim_hatalari' => [

                // ==================== SOSYAL MEDYA VE İLETİŞİM ====================
                // Rakam harf değişimleri (o→0, i→1, e→3, a→@)
                // Tekrar eden harfler ve eksik karakterler

                'g00gle',
                'go0gle',
                'googl3',
                'g0ogle',
                'gogle',
                'goog1e',
                'googIe',
                'faceb00k',
                'facebok',
                'fcebook',
                'faceb0ok',
                'f@cebook',
                'fac3book',
                'facebookk',
                'tw1tter',
                'tw1ttter',
                'twtter',
                'twitt3r',
                'tw1ter',
                'twiter',
                'twittr',
                '1nstagram',
                'instagarm',
                '1nsta',
                '1nst4gram',
                'inst4gram',
                'instagr@m',
                'instgram',
                'whatsap',
                'whatsappp',
                'wh@tsapp',
                'whatsap',
                'whtsapp',
                'whatsapp',
                'telegramm',
                'telegrmm',
                'telegr@m',
                'telegran',
                'telgram',
                'telegram',
                'signal',
                's1gnal',
                'signa1',
                'signal1',
                'sgnial',
                'snapchatt',
                'snapch@t',
                'snapchat',
                'snapch@t',
                'snaphat',
                'snapcht',
                'tiktok',
                't1ktok',
                't1kt0k',
                'tikttok',
                'tikt0k',
                'tiktok',
                'pinterest',
                'p1nterest',
                'pinterst',
                'pintrest',
                'pinteres',
                'redditt',
                'reditt',
                'reddit',
                'r3ddit',
                'redd1t',
                'redit',
                'twitch',
                'tw1tch',
                'tw1tchh',
                'twich',
                'twittch',
                'yaho0',
                'yaho',
                'y@hoo',
                'yahoo',
                'y@ho',
                'yah0',
                'gmail',
                'gma1l',
                'gmai1',
                'gma1l',
                'gmal',
                'gm@il',
                'outlook',
                'outlok',
                'outl00k',
                'outl0ok',
                'outook',
                'hotm@il',
                'hotmail',
                'hotma1l',
                'hotmai1',
                'hotmal',
                'icloud',
                'iclouud',
                'icl0ud',
                'iclod',
                'icloudd',
                'skypee',
                'skype',
                'skyppe',
                'skype',
                'skype',
                'zoom',
                'zo0m',
                'zoom',
                'zom',
                'zoom',
                'slackk',
                'sl@ck',
                'slak',
                'slack',
                'sl@ck',
                'discordd',
                'disc0rd',
                'discrod',
                'discod',
                'd1scord',
                'teams',
                'teamms',
                'te@ms',
                'tems',
                'teams',
                'messenger',
                'mesenger',
                'messanger',
                'messengr',
                'wechat',
                'wech@t',
                'wecha',
                'wechatt',
                'lineapp',
                'lineap',
                'line',
                'lineappp',
                'viber',
                'viberr',
                'v1ber',
                'viber',
                'kikmessenger',
                'kik',
                'k1k',
                'kikmessengr',
                'telegramapp',
                'telegramap',
                'telegram',

                // ==================== E-TİCARET VE ÖDEME PLATFORMLARI ====================
                // Finansal kuruluşlar için özel phishing varyasyonları

                'paypai',
                'paypal',
                'paypall',
                'p@ypal',
                'paypa1',
                'payp@l',
                'vennmo',
                'venmo',
                'venm0',
                'venmo',
                'vennno',
                'venmoo',
                'stripee',
                'str1pe',
                'str1pee',
                'stripe',
                'str1p3',
                'stripp',
                'skrilll',
                'skrill',
                'skr1ll',
                'skril',
                'skr1ll',
                'netellerr',
                'neteller',
                'netell3r',
                'neteler',
                'netellr',
                'payoneer',
                'pay0neer',
                'payoneer',
                'payoneeer',
                'payoner',
                'alipayy',
                'alipay',
                'al1pay',
                'alip@y',
                'alipa',
                'wechatpayy',
                'wechatpay',
                'wech@tpay',
                'wechatpa',
                'squaree',
                'square',
                'squ@re',
                'squre',
                'squaare',
                'revolutt',
                'revolut',
                'revolu7',
                'revolut',
                'revolutt',
                'n26bank',
                'n26',
                'n26bankk',
                'n26bnk',
                'n26ban',
                'monzoo',
                'monzo',
                'monz0',
                'monzo',
                'monzoo',
                'robinhoodd',
                'robinhood',
                'robinhod',
                'robinhood',
                'fidelityy',
                'fidelity',
                'fidel1ty',
                'fidellity',
                'tdameritradee',
                'tdameritrade',
                'tdameritrad',
                'wellsfargo0',
                'wellsfargo',
                'wellsfarg',
                'wellsfarg0',
                'chasee',
                'chase',
                'ch@se',
                'chase',
                'chasebank',
                'bankofamericaa',
                'bankofamerica',
                'bankofameric',
                'citiibank',
                'citibank',
                'citibankk',
                'c1tibank',
                'americanexpress',
                'amex',
                'amexpress',
                'americanexpres',
                'visa',
                'visaa',
                'v1sa',
                'vis@',
                'visacard',
                'mastercard',
                'mastercardd',
                'masterc@rd',
                'mastercard',
                'discoverr',
                'discover',
                'discover',
                'd1scover',
                'cryptoexchange',
                'cryptoexchage',
                'cryptoexchang',
                'binanse',
                'binance',
                'binancee',
                'b1nance',
                'binance',
                'coinbasse',
                'coinbase',
                'coinbasee',
                'coinb@se',
                'cryptoo',
                'bitc0in',
                'bitcoin',
                'bitco1n',
                'bitcoin',
                'ethereumm',
                'ethereum',
                'etherium',
                'etherem',
                'litecoinn',
                'litecoin',
                'liteco1n',
                'liteco1n',
                'dogeco1n',
                'dogecoin',
                'dogec0in',
                'dogecoin',
                'solana',
                'solana1',
                'solana',
                's0lana',
                'solanna',
                'cardano',
                'cardanoo',
                'cardan0',
                'cardano',
                'polkadot',
                'polkadott',
                'polkad0t',
                'polkadot',
                'avalanche',
                'avalanchee',
                'avalanch',
                'avalanche',
                'chainlinkk',
                'chainlink',
                'chain1ink',
                'chainlink',

                // ==================== YAZILIM VE TEKNOLOJİ MARKALARI ====================
                // Teknoloji ürünleri için sık taklit edilen markalar

                'micr0soft',
                'micros0ft',
                'microsoftt',
                'm1crosoft',
                'microsft',
                'microsoft',
                'app1e',
                'applee',
                'applle',
                'appl3',
                'apple',
                'appIe',
                'macbookk',
                'macb00k',
                'macbook',
                'macbo0k',
                'macbok',
                'iphonne',
                'iphone',
                'iphon3',
                'iph0ne',
                'iphone',
                'ipadp',
                'ipadd',
                'ipad',
                '1pad',
                'ip@d',
                'imacc',
                'imac',
                'im@c',
                'imac',
                '1mac',
                'macosss',
                'macos',
                'mac0s',
                'macos',
                'macoss',
                'windows10',
                'windows11',
                'wind0ws',
                'windowss',
                'w1ndows',
                'off1ce',
                'officee',
                'off1ce',
                'offce',
                '0ffice',
                'onenotee',
                'onen0te',
                'onenote',
                'onenot',
                'onenote',
                'excel1',
                'exc3l',
                'excel',
                'excell',
                'exc3l',
                'powerpointt',
                'pow3rpoint',
                'powerpoint',
                'powerpo1nt',
                'visualstudi0',
                'visualstudio',
                'visualstud1o',
                'vscodee',
                'vscode',
                'vsc0de',
                'vscod',
                'githubb',
                'gitlab',
                'g1thub',
                'github',
                'bitbuckett',
                'bitbucket',
                'bitbuck3t',
                'dockerer',
                'docker',
                'dock3r',
                'docker',
                'kubernetess',
                'kubernetes',
                'kubernete',
                'awsweb',
                'amaz0nweb',
                'aws',
                'awss',
                'googlecloud',
                'googlecloudd',
                'googlecl0ud',
                'cloudflaree',
                'cloudflare',
                'cloudfl@re',
                'adobee',
                'adobe',
                'adob3',
                'adobe',
                'photoshoppp',
                'photoshop',
                'photosh0p',
                'illustratorr',
                'illustrator',
                'illustrat0r',
                'premieree',
                'premiere',
                'premier3',
                'aftereffectss',
                'aftereffects',
                'aftereffect',
                'autodesk',
                'aut0cad',
                'autocad',
                'autocadd',
                'solidworks',
                'solidworkss',
                'solidw0rks',
                'unity3d',
                'unity',
                'un1ty',
                'unity3d',
                'unrealenginee',
                'unrealengine',
                'unrealeng1ne',
                'blender3d',
                'blender',
                'blender3d',
                'figmaa',
                'figma',
                'f1gma',
                'figma',
                'sketchapp',
                'sketch',
                'sketchapp',
                'notionn',
                'notion',
                'not1on',
                'slackkk',
                'slack',
                'sl@ck',
                'jiraapp',
                'jira',
                'j1ra',
                'treelllo',
                'trello',
                'trell0',
                'asanaapp',
                'asana',
                'asan@',
                'clickupp',
                'clickup',
                'cl1ckup',

                // ==================== DİĞER POPÜLER PLATFORMLAR ====================
                // Eğlence, içerik ve diğer servisler

                'netfl1x',
                'netflixx',
                'netf1ix',
                'netflix',
                'netfl1x',
                'spot1fy',
                'spotifyy',
                'sp0tify',
                'spotify',
                'spot1fy',
                'deezer',
                'deezerr',
                'deez3r',
                'deezer',
                'applemusic',
                'applemus1c',
                'applemus1c',
                'soundcloudd',
                'soundcloud',
                'soundcl0ud',
                'tidal',
                'tida1',
                'tid@l',
                'tidal',
                'youtubee',
                'y0utube',
                'youtube',
                'youtub3',
                'vimeoo',
                'vimeo',
                'v1meo',
                'vimeo',
                'dailymotionn',
                'dailym0tion',
                'dailymotion',
                'twitchh',
                'tw1tch',
                'twitch',
                't1ktokkk',
                'tiktok',
                't1ktok',
                'reddittt',
                'reddit',
                'redd1t',
                'pinterestt',
                'pinterest',
                'p1nterest',
                'quoraa',
                'quora',
                'qu0ra',
                'mediumm',
                'medium',
                'med1um',
                'wordpresss',
                'wordpress',
                'wordpres',
                'bloggerr',
                'blogger',
                'blogg3r',
                'wixx',
                'wix',
                'w1x',
                'squarespacee',
                'squarespace',
                'squarespac3',
                'dribbblee',
                'dribbble',
                'dribbbl3',
                'behancee',
                'behance',
                'beh@nce',
                'patreon',
                'patre0n',
                'patreon',
                'kickstarterr',
                'kickstarter',
                'kickstart3r',
                'indiegogo',
                'indieg0go',
                'indiegogo',
                'fiverrr',
                'fiverr',
                'f1verr',
                'upworkk',
                'upwork',
                'upw0rk',
                'freelancer',
                'freelancer',
                'freelanc3r',
                'etsy',
                'etsy',
                '3tsy',
                'ebayy',
                'ebay',
                '3bay',
                'amazonn',
                'amazon',
                'amaz0n',
                'aliexpresss',
                'aliexpress',
                'aliexpr3ss',
                'mercadolibre',
                'mercadol1bre',
                'mercadolibre',
                'rakuten',
                'rakut3n',
                'rakuten',
                'shopifyy',
                'shopify',
                'sh0pify',
                'bigcommercee',
                'bigcommerce',
                'bigcomm3rce',
                'magento',
                'magent0',
                'magento',
                'opencartt',
                'opencart',
                'openc@rt',
                'prestaashoppp',
                'prestashop',
                'prestash0p',
                'woocommercee',
                'woocommerce',
                'woocommerc3',

                // ==================== DEPOLAMA VE PAYLAŞIM SERVİSLERİ ====================
                // Bulut depolama ve dosya paylaşım hizmetleri

                'dropboxx',
                'dropb0x',
                'dropbox',
                'dr0pbox',
                'drivee',
                'dr1ve',
                'drive',
                'driv3',
                'mega',
                'meg@',
                'mega',
                'm3ga',
                'mediafiree',
                'medi@fire',
                'mediafire',
                'mediaf1re',
                'we-transfer',
                'wetransferr',
                'wetransfer',
                'wetransf3r',
                'google_drive',
                'googledrive',
                'googledr1ve',
                'onedrivee',
                'onedrive',
                'onedr1ve',
                'boxnet',
                'box',
                'b0x',
                'pcloud',
                'pcl0ud',
                'pcloud',
                'icloudd',
                'icloud',
                'icl0ud',
                'synccom',
                'sync',
                'syncc',
                'tresorit',
                'tresor1t',
                'tresorit',
                'zoolark',
                'zoolark',
                'zool@rk',
                'yandexdiskk',
                'yand3xdisk',
                'yandexdisk',
                'degoo',
                'degoo',
                'deg00',
                'koofr',
                'koofr',
                'k00fr',
                'internxt',
                'internxt',
                'internx',
                'storj',
                'storj',
                'st0rj',
                'filecrypt',
                'filecrypt',
                'filecr1pt',
                'cryptomatorr',
                'crypt0mator',
                'cryptomator'
            ],
            // Güvenilir marka domainleri
            'guvenilir_marka_domainleri' => [
                'google.com',
                'facebook.com',
                'apple.com',
                'microsoft.com',
                'amazon.com',
                'twitter.com',
                'instagram.com',
                'linkedin.com',
                'whatsapp.com',
                'telegram.org',
                'binance.com',
                'coinbase.com',
                'paypal.com',
                'ebay.com',
                'wellsfargo.com',
                'chase.com',
                'youtube.com',
                'github.com',
                'stackoverflow.com',
                'wikipedia.org',
                'reddit.com',
                'netflix.com',
                'spotify.com',
                'twitch.tv',
                'discord.com',
                'slack.com',
                'zoom.us',
                'dropbox.com',
                'onedrive.com',
                'icloud.com',
                'gmail.com',
                'outlook.com',
                'yahoo.com',
                'hotmail.com',
                'mozilla.org',
                'firefox.com',
                'chrome.com',
                'opera.com',
                'safari.com',
                'edge.com',
                'brave.com',
                'duckduckgo.com',
                'bing.com',
                'yandex.com',
                'baidu.com',
                'sogou.com',
                'naver.com',
                'daum.net',
                'zoho.com',
                'godaddy.com',
                'namecheap.com',
                'cloudflare.com',
                'akamai.com'
            ],

            // Harici servisler
            'virus_total_api_anahtari' => $_ENV['VIRUS_TOTAL_API_KEY'] ?? getenv('VIRUS_TOTAL_API_KEY') ?: null,
            'harici_api_kullan' => (!empty($_ENV['VIRUS_TOTAL_API_KEY'] ?? getenv('VIRUS_TOTAL_API_KEY'))),

            // WHOIS sunucuları
            'whois_servers' => [
                // Genel TLD'ler
                'com' => 'whois.verisign-grs.com',
                'net' => 'whois.verisign-grs.com',
                'org' => 'whois.pir.org',
                'info' => 'whois.afilias.net',
                'biz' => 'whois.biz',

                // Eğitim ve devlet
                'edu' => 'whois.educause.edu',
                'gov' => 'whois.dotgov.gov',
                'mil' => 'whois.nic.mil',
                'int' => 'whois.iana.org',

                // Ülke kodu TLD'leri (ccTLD)
                'io' => 'whois.nic.io',
                'co' => 'whois.nic.co',
                'ai' => 'whois.nic.ai',
                'uk' => 'whois.nic.uk',
                'de' => 'whois.denic.de',
                'fr' => 'whois.nic.fr',
                'it' => 'whois.nic.it',
                'es' => 'whois.nic.es',
                'nl' => 'whois.domain-registry.nl',
                'se' => 'whois.iis.se',
                'no' => 'whois.norid.no',
                'dk' => 'whois.dk-hostmaster.dk',
                'fi' => 'whois.fi',
                'ru' => 'whois.tcinet.ru',
                'ua' => 'whois.ua',
                'pl' => 'whois.dns.pl',
                'cz' => 'whois.nic.cz',
                'sk' => 'whois.sk-nic.sk',
                'hu' => 'whois.nic.hu',
                'ro' => 'whois.rotld.ro',
                'bg' => 'whois.register.bg',
                'gr' => 'whois.iana.org',
                'tr' => 'whois.nic.tr',
                'jp' => 'whois.jprs.jp',
                'cn' => 'whois.cnnic.cn',
                'kr' => 'whois.kr',
                'in' => 'whois.registry.in',
                'au' => 'whois.auda.org.au',
                'nz' => 'whois.srs.net.nz',
                'ca' => 'whois.cira.ca',
                'mx' => 'whois.mx',
                'br' => 'whois.registro.br',
                'ar' => 'whois.nic.ar',
                'ch' => 'whois.nic.ch',
                'at' => 'whois.nic.at',
                'be' => 'whois.dns.be',
                'pt' => 'whois.dns.pt',
                'ie' => 'whois.weare.ie',
                'sg' => 'whois.sgnic.sg',
                'hk' => 'whois.hkirc.hk',
                'tw' => 'whois.twnic.net.tw',
                'my' => 'whois.mynic.my',
                'th' => 'whois.thnic.co.th',
                'ph' => 'whois.dot.ph',
                'id' => 'whois.pandi.or.id',
                'vn' => 'whois.vnnic.vn',

                // Yeni gTLD'ler (Generic Top-Level Domains)
                'app' => 'whois.nic.google',
                'dev' => 'whois.nic.google',
                'blog' => 'whois.nic.google',
                'shop' => 'whois.nic.google',
                'site' => 'whois.centralnic.com',
                'online' => 'whois.centralnic.com',
                'xyz' => 'whois.nic.xyz',
                'top' => 'whois.nic.top',
                'tech' => 'whois.nic.tech',
                'space' => 'whois.nic.space',
                'store' => 'whois.nic.store',
                'fun' => 'whois.nic.fun',
                'live' => 'whois.centralnic.com',
                'club' => 'whois.nic.club',
                'news' => 'whois.rightside.co',
                'media' => 'whois.rightside.co',
                'tv' => 'whois.nic.tv',
                'me' => 'whois.nic.me',
                'name' => 'whois.nic.name',
                'pro' => 'whois.afilias.net',
                'mobi' => 'whois.afilias.net',
                'tel' => 'whois.nic.tel',
                'travel' => 'whois.nic.travel',
                'asia' => 'whois.nic.asia',
                'aero' => 'whois.aero',
                'cat' => 'whois.cat',
                'coop' => 'whois.nic.coop',
                'jobs' => 'whois.verisign-grs.com',
                'museum' => 'whois.museum',
                'post' => 'whois.dotpostregistry.net',

                // Güvenlik ve finans TLD'leri
                'bank' => 'whois.nic.bank',
                'insurance' => 'whois.nic.insurance',
                'secure' => 'whois.nic.secure',
                'safe' => 'whois.nic.safe',

                // Bölgesel TLD'ler
                'london' => 'whois.nic.london',
                'nyc' => 'whois.nic.nyc',
                'tokyo' => 'whois.nic.tokyo',
                'berlin' => 'whois.nic.berlin',
                'paris' => 'whois.nic.paris',
                'moscow' => 'whois.nic.moscow',
                'istanbul' => 'whois.afilias-srs.net',

                // Marka TLD'leri
                'apple' => 'whois.afilias-srs.net',
                'google' => 'whois.nic.google',
                'microsoft' => 'whois.nic.microsoft',
                'amazon' => 'whois.nic.amazon',
                'samsung' => 'whois.nic.samsung',

                // Özel amaçlı TLD'ler
                'example' => 'whois.iana.org',
                'test' => 'whois.iana.org',
                'localhost' => 'whois.iana.org',

                // Türkiye özel TLD'leri
                'com.tr' => 'whois.nic.tr',
                'org.tr' => 'whois.nic.tr',
                'net.tr' => 'whois.nic.tr',
                'edu.tr' => 'whois.nic.tr',
                'gov.tr' => 'whois.nic.tr',
                'bel.tr' => 'whois.nic.tr',
                'pol.tr' => 'whois.nic.tr',
                'mil.tr' => 'whois.nic.tr',
                'k12.tr' => 'whois.nic.tr',
                'av.tr' => 'whois.nic.tr',
                'bbs.tr' => 'whois.nic.tr',
                'name.tr' => 'whois.nic.tr',

                // Diğer önemli TLD'ler
                'ac' => 'whois.nic.ac',
                'ad' => 'whois.nic.ad',
                'ae' => 'whois.aeda.net.ae',
                'af' => 'whois.nic.af',
                'ag' => 'whois.nic.ag',
                'am' => 'whois.amnic.net',
                'aq' => 'whois.nic.aq',
                'aw' => 'whois.nic.aw',
                'ax' => 'whois.ax',
                'az' => 'whois.az',
                'ba' => 'whois.ripe.net',
                'bb' => 'whois.telecoms.gov.bb',
                'bd' => 'whois.registry.gov.bd',
                'bf' => 'whois.registre.bf',
                'bh' => 'whois.telecoms.gov.bh',
                'bi' => 'whois1.nic.bi',
                'bj' => 'whois.nic.bj',
                'bm' => 'whois.bermudanic.bm',
                'bn' => 'whois.bnnic.bn',
                'bo' => 'whois.nic.bo',
                'bs' => 'whois.nic.bs',
                'bt' => 'whois.nic.bt',
                'bw' => 'whois.nic.net.bw',
                'by' => 'whois.cctld.by',
                'bz' => 'whois.belizenic.bz',
                'cc' => 'whois.nic.cc',
                'cd' => 'whois.nic.cd',
                'cf' => 'whois.dot.cf',
                'cg' => 'whois.nic.cg',
                'ci' => 'whois.nic.ci',
                'ck' => 'whois.ck-nic.org.ck',
                'cl' => 'whois.nic.cl',
                'cm' => 'whois.netcom.cm',
                'cr' => 'whois.nic.cr',
                'cu' => 'whois.nic.cu',
                'cv' => 'whois.nic.cv',
                'cw' => 'whois.nic.cw',
                'cx' => 'whois.nic.cx',
                'cy' => 'whois.cynric.cy',
                'dj' => 'whois.nic.dj',
                'dm' => 'whois.nic.dm',
                'do' => 'whois.nic.do',
                'dz' => 'whois.nic.dz',
                'ec' => 'whois.nic.ec',
                'ee' => 'whois.tld.ee',
                'eg' => 'whois.ripe.net',
                'er' => 'whois.nic.er',
                'et' => 'whois.ethiotelecom.et',
                'eu' => 'whois.eu',
                'fj' => 'whois.usp.ac.fj',
                'fm' => 'whois.nic.fm',
                'fo' => 'whois.ripe.net',
                'ga' => 'whois.dot.ga',
                'gd' => 'whois.nic.gd',
                'ge' => 'whois.ripe.net',
                'gf' => 'whois.mediaserv.net',
                'gg' => 'whois.gg',
                'gh' => 'whois.nic.gh',
                'gi' => 'whois2.afilias-grs.net',
                'gl' => 'whois.nic.gl',
                'gm' => 'whois.ripe.net',
                'gn' => 'whois.ripe.net',
                'gp' => 'whois.nic.gp',
                'gq' => 'whois.dominio.gq',
                'gt' => 'whois.gt',
                'gu' => 'whois.nic.gu',
                'gw' => 'whois.nic.gw',
                'gy' => 'whois.registry.gy',
                'hn' => 'whois.nic.hn',
                'hr' => 'whois.dns.hr',
                'ht' => 'whois.nic.ht',
                'il' => 'whois.isoc.org.il',
                'iq' => 'whois.cmc.iq',
                'ir' => 'whois.nic.ir',
                'is' => 'whois.isnic.is',
                'je' => 'whois.je',
                'jm' => 'whois.ripe.net',
                'jo' => 'whois.dns.jo',
                'ke' => 'whois.kenic.or.ke',
                'kg' => 'whois.domain.kg',
                'kh' => 'whois.nic.kh',
                'ki' => 'whois.nic.ki',
                'km' => 'whois.ripe.net',
                'kn' => 'whois.nic.kn',
                'kp' => 'whois.kcce.kp',
                'kw' => 'whois.nic.kw',
                'ky' => 'whois.kyregistry.ky',
                'kz' => 'whois.nic.kz',
                'la' => 'whois.nic.la',
                'lb' => 'whois.lbdr.org.lb',
                'lc' => 'whois2.afilias-grs.net',
                'li' => 'whois.nic.li',
                'lk' => 'whois.nic.lk',
                'lr' => 'whois.nic.lr',
                'ls' => 'whois.nic.ls',
                'lt' => 'whois.domreg.lt',
                'lu' => 'whois.dns.lu',
                'lv' => 'whois.nic.lv',
                'ly' => 'whois.nic.ly',
                'ma' => 'whois.iam.net.ma',
                'mc' => 'whois.ripe.net',
                'md' => 'whois.nic.md',
                'mg' => 'whois.nic.mg',
                'mh' => 'whois.ripe.net',
                'mk' => 'whois.ripe.net',
                'ml' => 'whois.dot.ml',
                'mm' => 'whois.registry.gov.mm',
                'mn' => 'whois.nic.mn',
                'mo' => 'whois.monic.mo',
                'mp' => 'whois.ripe.net',
                'mq' => 'whois.mediaserv.net',
                'mr' => 'whois.ripe.net',
                'ms' => 'whois.nic.ms',
                'mt' => 'whois.ripe.net',
                'mu' => 'whois.nic.mu',
                'mv' => 'whois.ripe.net',
                'mw' => 'whois.nic.mw',
                'mz' => 'whois.nic.mz',
                'na' => 'whois.na-nic.com.na',
                'nc' => 'whois.cctld.nc',
                'ne' => 'whois.nic.ne',
                'nf' => 'whois.nic.nf',
                'ng' => 'whois.nic.net.ng',
                'ni' => 'whois.nic.ni',
                'np' => 'whois.registry.np',
                'nr' => 'whois.nic.nr',
                'nu' => 'whois.iis.nu',
                'om' => 'whois.registry.om',
                'pa' => 'whois.nic.pa',
                'pe' => 'whois.nic.pe',
                'pf' => 'whois.registry.pf',
                'pg' => 'whois.ripe.net',
                'pk' => 'whois.pknic.net.pk',
                'pm' => 'whois.nic.pm',
                'pn' => 'whois.nic.pn',
                'pr' => 'whois.afilias-srs.net',
                'ps' => 'whois.pnina.ps',
                'pw' => 'whois.nic.pw',
                'py' => 'whois.nic.py',
                'qa' => 'whois.registry.qa',
                're' => 'whois.nic.re',
                'rs' => 'whois.rnids.rs',
                'rw' => 'whois.ricta.org.rw',
                'sa' => 'whois.nic.net.sa',
                'sb' => 'whois.nic.net.sb',
                'sc' => 'whois2.afilias-grs.net',
                'sd' => 'whois.sd',
                'sl' => 'whois.nic.sl',
                'sm' => 'whois.ripe.net',
                'sn' => 'whois.nic.sn',
                'so' => 'whois.nic.so',
                'sr' => 'whois.ripe.net',
                'ss' => 'whois.nic.ss',
                'st' => 'whois.nic.st',
                'sv' => 'whois.nic.sv',
                'sx' => 'whois.sx',
                'sy' => 'whois.tld.sy',
                'sz' => 'whois.registry.sz',
                'tc' => 'whois.meridiantld.net',
                'td' => 'whois.nic.td',
                'tg' => 'whois.nic.tg',
                'tj' => 'whois.nic.tj',
                'tk' => 'whois.nic.tk',
                'tl' => 'whois.nic.tl',
                'tm' => 'whois.nic.tm',
                'tn' => 'whois.ati.tn',
                'to' => 'whois.tonic.to',
                'tp' => 'whois.ripe.net',
                'tt' => 'whois.nic.tt',
                'tz' => 'whois.tznic.or.tz',
                'ug' => 'whois.co.ug',
                'uy' => 'whois.nic.org.uy',
                'uz' => 'whois.cctld.uz',
                'va' => 'whois.ripe.net',
                'vc' => 'whois2.afilias-grs.net',
                've' => 'whois.nic.ve',
                'vg' => 'whois.adamsnames.tc',
                'vu' => 'whois.vunic.vu',
                'wf' => 'whois.nic.wf',
                'ws' => 'whois.website.ws',
                'ye' => 'whois.ripe.net',
                'yt' => 'whois.nic.yt',
                'zm' => 'whois.nic.zm',
                'zw' => 'whois.zispa.org.zw'
            ],

            // Önbellek ayarları
            'onbellek_ttl' => 3600,

            // DNS sunucuları
            'dns_servers' => [
                '8.8.8.8',
                '8.8.4.4',

                // Cloudflare DNS
                '1.1.1.1',
                '1.0.0.1',

                // Quad9 DNS (Güvenlik odaklı)
                '9.9.9.9',
                '149.112.112.112',

                // OpenDNS (Cisco)
                '208.67.222.222',
                '208.67.220.220',

                // Comodo Secure DNS
                '8.26.56.26',
                '8.20.247.20',

                // Yandex DNS
                '77.88.8.8',
                '77.88.8.1',

                // AdGuard DNS (Reklam engelleme)
                '94.140.14.14',
                '94.140.15.15',

                // CleanBrowsing DNS (Güvenlik filtreleme)
                '185.228.168.9',
                '185.228.169.9',
            ],




        ], $this->secenekler);

        $this->tehditkontrolu();
    }

    public function analizEt(string $url): array
    {

        $baslangic_zamani = microtime(true);

        $sonuc = [
            'puan' => 0,
            'karar' => 'temiz',
            'guven' => 0,
            'nedenler' => [],
            'ozellikler' => [],
            'tehdit_zekasi' => [],
            'analiz_zamani' => 0,
            'yonlendirme_zinciri' => [],
            'url' => $url,
        ];

        try {
            $url = $this->urlNormalizeEt($url);
            if (!$url) {
                return $this->sonucOlustur($sonuc, 100, 'gecersiz_url', 'Geçersiz URL formatı');
            }

            $ayrilmis_url = parse_url($url);
            $ana_makine = $ayrilmis_url['host'] ?? '';

            if (empty($ana_makine)) {
                return $this->sonucOlustur($sonuc, 100, 'gecersiz_ana_makine', 'Host bilgisi bulunamadı');
            }

            // Önbellek kontrolü
            $onbellek_anahtari = md5($url);
            if (
                isset($this->onbellek[$onbellek_anahtari]) &&
                time() - $this->onbellek[$onbellek_anahtari]['timestamp'] < $this->secenekler['onbellek_ttl']
            ) {
                return $this->onbellek[$onbellek_anahtari]['sonuc'];
            }

            $ozellikler = $this->ozellikCikar($url, $ayrilmis_url);
            $sonuc['ozellikler'] = $ozellikler;

            if ($this->secenekler['harici_api_kullan']) {
                $sonuc['tehdit_zekasi'] = $this->tehditKontrol($ana_makine);
            }

            $gelismis_ozellikler = $this->gelismisAnaliz($url, $ana_makine);
            $ozellikler = array_merge($ozellikler, $gelismis_ozellikler);
            $sonuc['ozellikler'] = $ozellikler;

            $puan = $this->puanHesapla($ozellikler, $sonuc['tehdit_zekasi']);
            $sonuc['puan'] = max(0, min(100, $puan));
            $sonuc['guven'] = $this->guvenHesapla($ozellikler);
            $sonuc['karar'] = $this->kararBelirleGuveneGore($sonuc['guven']);
            $sonuc['nedenler'] = $this->nedenlerOlustur($ozellikler, $sonuc['tehdit_zekasi']);
            $sonuc['yonlendirme_zinciri'] = $ozellikler['yonlendirme_analizi']['zincirler'] ?? [];

            // Önbelleğe al
            $this->onbellek[$onbellek_anahtari] = [
                'sonuc' => $sonuc,
                'timestamp' => time()
            ];

        } catch (Exception $e) {
            $sonuc['nedenler'][] = 'Analiz sırasında hata: ' . $e->getMessage();
            $sonuc['puan'] = 50;
            $sonuc['karar'] = 'supheli';
            error_log("Phishing analiz hatası: " . $e->getMessage());
        }

        $sonuc['analiz_zamani'] = round(microtime(true) - $baslangic_zamani, 3);
        return $sonuc;
    }

    private function ozellikCikar(string $url, array $ayrilmis_url): array
    {
        $ana_makine = $ayrilmis_url['host'] ?? '';
        $yol = $ayrilmis_url['path'] ?? '';
        $sorgu = $ayrilmis_url['query'] ?? '';

        return [
            'url_uzunlugu' => strlen($url),
            'ana_makine_uzunlugu' => strlen($ana_makine),
            'yol_uzunlugu' => strlen($yol),
            'kimlik_bilgisi_var' => $this->kimlikBilgisiVarMi($url),
            'at_sembolu_var' => str_contains($url, '@'),
            'ip_ana_makinesi' => $this->ipAdresiMi($ana_makine),
            'port_anomalisi' => $this->portAnomalisiKontrol($ayrilmis_url),
            'alt_alan_sayisi' => $this->altAlanSayisi($ana_makine),
            'supheli_tld' => $this->supheliTldMi($ana_makine),
            'guvenilir_tld' => $this->guvenilirTldMi($ana_makine),
            'punycode_kullanildi' => $this->punycodeKullanirMi($ana_makine),
            'idn_homograf' => $this->homografSaldirisiTespit($ana_makine),
            'rakam_orani' => $this->rakamOraniHesapla($yol . $sorgu),
            'entropi' => $this->entropiHesapla($yol . $sorgu),
            'ozel_karakter_sayisi' => $this->ozelKarakterSayisi($url),
            'marka_benzerligi' => $this->markaBenzerligiHesapla($url),
            'yazim_hatasi_puani' => $this->yazimHatasiTespit($ana_makine),
            'https_kullanir' => stripos($ayrilmis_url['scheme'] ?? '', 'https') === 0,
            'standart_disi_port' => $this->standartDisiPortMu($ayrilmis_url),
            'supheli_karakter_var' => $this->supheliKarakterVarMi($ana_makine),
        ];
    }

    private function gelismisAnaliz(string $url, string $ana_makine): array
    {
        $whois_bilgi = $this->whoisBilgiGetir($ana_makine);
        $alan_yasi_gun = $this->alanYasiParseEt($whois_bilgi);
        $yonlendirme_analiz = $this->yonlendirmeAnaliz($url);

        $dns_kayitlari = $this->dnsKayitKontrol($ana_makine);
        $dns_basarisiz = empty($dns_kayitlari);

        $sertifika_analizi = $this->sertifikaAnaliz($ana_makine);
        $ssl_basarisiz = !$sertifika_analizi['gecerli'] && $sertifika_analizi['sertifika_veren'] === 'bilinmiyor';

        $http_basliklari = $this->httpBaslikAnaliz($url);
        $http_basarisiz = empty($http_basliklari);

        $whois_basarisiz = strpos($whois_bilgi, 'alınamadı') !== false;

        $acik_portlar = $this->acikPortlariKontrol($ana_makine);
        $supheli_portlar_acik = $this->supheliPortlarAcikMi($acik_portlar);

        return [
            'yonlendirme_analizi' => $yonlendirme_analiz,
            'alan_yasi_gun' => $alan_yasi_gun,
            'whois_bilgi_mevcut' => !empty($whois_bilgi) && $whois_bilgi !== 'Whois bilgisi alınamadı.',
            'whois_ham_veri' => $whois_bilgi,
            'alan_popularitesi' => $this->alanPopularitesiTahmin($ana_makine),
            'sertifika_analizi' => $sertifika_analizi,
            'dns_kayitlari' => $dns_kayitlari,
            'http_basliklari' => $http_basliklari,
            'dns_kayit_sayisi' => $this->dnsKayitSayisi($ana_makine),
            'dns_basarisiz' => $dns_basarisiz,
            'ssl_basarisiz' => $ssl_basarisiz,
            'http_basarisiz' => $http_basarisiz,
            'whois_basarisiz' => $whois_basarisiz,
            'acik_portlar' => $acik_portlar,
            'supheli_portlar_acik' => $supheli_portlar_acik,
        ];
    }

    private function portAnomalisiKontrol(array $ayrilmis_url): bool
    {
        $port = $ayrilmis_url['port'] ?? null;
        $sema = $ayrilmis_url['scheme'] ?? 'http';

        if (!$port)
            return false;

        $standart_portlar = [
            'http' => 80,
            'https' => 443,
            'ftp' => 21,
            'ftps' => 990,
            'sftp' => 22,
        ];

        $beklenen_port = $standart_portlar[strtolower($sema)] ?? null;
        return $beklenen_port && $port != $beklenen_port;
    }

    private function altAlanSayisi(string $ana_makine): int
    {
        $parcalar = explode('.', $ana_makine);
        $tld_parcalari = count($parcalar);

        if ($tld_parcalari <= 2)
            return 0;

        // ccTLD'ler için özel kontrol (co.uk, com.tr vb.)
        $cctld_combinations = ['co.uk', 'com.tr', 'org.uk', 'net.uk', 'ac.uk', 'gov.uk', 'edu.tr', 'k12.tr'];
        $last_two = implode('.', array_slice($parcalar, -2));
        if (in_array($last_two, $cctld_combinations)) {
            return max(0, $tld_parcalari - 3);
        }

        return max(0, $tld_parcalari - 2);
    }   

    private function supheliTldMi(string $ana_makine): bool
    {
        $tld = $this->tldCikar($ana_makine);
        return in_array($tld, $this->secenekler['supheli_tldler']);
    }

    private function guvenilirTldMi(string $ana_makine): bool
    {
        $tld = $this->tldCikar($ana_makine);
        return in_array($tld, $this->secenekler['guvenilir_tldler']);
    }

    private function tldCikar(string $ana_makine): string
    {
        $parcalar = explode('.', $ana_makine);
        return strtolower(end($parcalar));
    }

    private function punycodeKullanirMi(string $ana_makine): bool
    {
        return strpos($ana_makine, 'xn--') !== false;
    }

    private function homografSaldirisiTespit(string $ana_makine): bool
    {
        // Unicode karakterlerle homograf saldırısı tespiti
        $supheli_karakterler = [
            'α',
            'β',
            'γ',
            'δ',
            'ε',
            'η',
            'ι',
            'κ',
            'λ',
            'μ',
            'ν',
            'ο',
            'π',
            'ρ',
            'σ',
            'τ',
            'υ',
            'ω',
            'χ',
            'ψ',
            'ξ',
            'ζ',
            'а',
            'в',
            'с',
            'е',
            'і',
            'ј',
            'о',
            'р',
            'ѕ',
            'у',
            'х',
            'ҭ',
            'ъ',
            'ь',
            'ѣ',
            'ѳ',
            'ѵ',
            'ѡ',
            'ѻ',
            'ѧ',
            'ѩ',
            'ѫ',
            'ѭ',
            'ѯ',
            'ѱ',
            'ѳ',
            'ѵ',
            'ѷ',
            'ѹ',
            'ѻ',
            'ѽ',
            'ѿ',
            'ҁ',
            'ҋ',
            'ҍ',
            'ҏ',
            'ґ',
            'ғ',
            'ҕ',
            'җ',
            'ҙ',
            'қ',
            'ҝ',
            'ҟ',
            'ҡ',
            'ң',
            'ҥ',
            'ҧ',
            'ҩ',
            'ҫ',
            'ҭ',
            'ү',
            'ұ',
            'ҳ',
            'ҵ',
            'ҷ',
            'ҹ',
            'һ',
            'ҽ',
            'ҿ',
            'ӂ',
            'ӄ',
            'ӆ',
            'ӈ',
            'ӊ',
            'ӌ',
            'ӎ'
        ];

        foreach ($supheli_karakterler as $karakter) {
            if (strpos($ana_makine, $karakter) !== false) {
                return true;
            }
        }

        // Punycode ile homograf kontrolü
        if ($this->punycodeKullanirMi($ana_makine)) {
            try {
                if (function_exists('idn_to_utf8')) {
                    $cozulmus = idn_to_utf8($ana_makine, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
                    if ($cozulmus && $cozulmus !== $ana_makine) {
                        // Çözülen domain orijinalinden farklıysa
                        return true;
                    }
                }
            } catch (Exception $e) {
                // IDN conversion hatası
                return true;
            }
        }

        return false;
    }

    private function supheliKarakterVarMi(string $ana_makine): bool
    {
        // Domain adında şüpheli karakterler: 0 yerine o, 1 yerine l/i, 3 yerine e, vb.
        $supheli_harf_degistirmeleri = [
            '0' => 'o',
            '1' => 'i',
            '3' => 'e',
            '4' => 'a',
            '5' => 's',
            '6' => 'g',
            '7' => 't',
            '8' => 'b',
            '9' => 'g',
            '@' => 'a',
            '$' => 's',
            '!' => 'i',
        ];

        foreach ($supheli_harf_degistirmeleri as $supheli => $gercek) {
            if (strpos($ana_makine, $supheli) !== false) {
                return true;
            }
        }

        return false;
    }

    private function rakamOraniHesapla(string $metin): float
    {
        if (empty($metin))
            return 0.0;
        $rakamlar = preg_replace('/[^0-9]/', '', $metin);
        return strlen($rakamlar) / strlen($metin);
    }

    private function entropiHesapla(string $metin): float
    {
        if (empty($metin))
            return 0.0;

        $karakter_sayilari = [];
        $uzunluk = strlen($metin);

        for ($i = 0; $i < $uzunluk; $i++) {
            $karakter = $metin[$i];
            $karakter_sayilari[$karakter] = ($karakter_sayilari[$karakter] ?? 0) + 1;
        }

        $entropi = 0.0;
        foreach ($karakter_sayilari as $sayi) {
            $olasilik = $sayi / $uzunluk;
            $entropi -= $olasilik * log($olasilik, 2);
        }

        return $entropi;
    }

    private function ozelKarakterSayisi(string $url): int
    {
        preg_match_all('/[{}|\\\\<>\'"`%$#@!~^&*()+=\[\];:,?]/', $url, $eslesmeler);
        return count($eslesmeler[0] ?? []);
    }

    private function markaBenzerligiHesapla(string $url): float
    {
        $benzerlik = 0.0;
        $url_kucuk = strtolower($url);
        $ana_makine = parse_url($url, PHP_URL_HOST) ?? '';

        // Güvenilir domain kontrolü
        foreach ($this->secenekler['guvenilir_marka_domainleri'] as $guvenilir_domain) {
            if ($ana_makine === $guvenilir_domain || str_ends_with($ana_makine, '.' . $guvenilir_domain)) {
                return 0.0;
            }
        }

        foreach ($this->secenekler['marka_anahtar_kelimeleri'] as $marka) {
            // Direkt içerme kontrolü
            if (strpos($url_kucuk, $marka) !== false) {
                $benzerlik += 0.3;
            }

            // Levenshtein distance ile benzerlik kontrolü
            if (!empty($ana_makine)) {
                $mesafe = levenshtein($ana_makine, $marka);
                $maks_uzunluk = max(strlen($ana_makine), strlen($marka));
                if ($maks_uzunluk > 0) {
                    $benzerlik_payi = (1 - ($mesafe / $maks_uzunluk)) * 0.2;
                    if ($benzerlik_payi > 0.1) { // Sadece anlamlı benzerlikler
                        $benzerlik += $benzerlik_payi;
                    }
                }
            }
        }

        return min(1.0, $benzerlik);
    }

    private function yazimHatasiTespit(string $ana_makine): float
    {
        $puan = 0.0;
        $ana_makine_kucuk = strtolower($ana_makine);

        // Yaygın yazım hataları
        foreach ($this->secenekler['yaygin_yazim_hatalari'] as $yazim_hatasi) {
            if (strpos($ana_makine_kucuk, $yazim_hatasi) !== false) {
                $puan += 0.5;
            }
        }

        // Karakter değişimleri (o -> 0, l -> 1, etc.)
        $yaygin_degisimler = [
            'o' => '0',
            'i' => '1',
            'l' => '1',
            's' => '5',
            'e' => '3',
            'a' => '4',
            't' => '7',
            'b' => '8',
            'g' => '9',
            'z' => '2'
        ];

        $degistirilmis_ana_makine = $ana_makine_kucuk;
        foreach ($yaygin_degisimler as $orijinal => $degisim) {
            $degistirilmis_ana_makine = str_replace($orijinal, $degisim, $degistirilmis_ana_makine);
        }

        foreach ($this->secenekler['marka_anahtar_kelimeleri'] as $marka) {
            if (strpos($degistirilmis_ana_makine, $marka) !== false) {
                $puan += 0.3;
            }
        }

        // Ekstra nokta veya tire kontrolü
        if (substr_count($ana_makine, '.') > 2) {
            $puan += 0.2;
        }

        if (substr_count($ana_makine, '-') > 1) {
            $puan += 0.2;
        }

        return min(1.0, $puan);
    }

    private function standartDisiPortMu(array $ayrilmis_url): bool
    {
        $port = $ayrilmis_url['port'] ?? null;
        if (!$port)
            return false;

        $standart_portlar = [80, 443, 21, 22, 25, 110, 143, 993, 995, 587, 465, 2082, 2083, 2086, 2087, 2095, 2096];
        return !in_array($port, $standart_portlar);
    }

    private function yonlendirmeAnaliz(string $url): array
    {
        $onbellek_anahtari = 'yonlendirme_' . md5($url);
        if (isset($this->onbellek[$onbellek_anahtari])) {
            return $this->onbellek[$onbellek_anahtari];
        }

        $zincirler = [];
        $sayi = 0;
        $supheli_desen = false;
        $son_alan_uyumsuzlugu = false;

        try {
            $mevcut_url = $url;
            $orijinal_alan = parse_url($url, PHP_URL_HOST);
            $max_yonlendirme = $this->secenekler['maks_yonlendirme'];

            for ($i = 0; $i < $max_yonlendirme; $i++) {
                $headers = @get_headers($mevcut_url, 1, stream_context_create($this->httpBaglamiOlustur()));

                if (!$headers) {
                    break;
                }

                $this->son_http_durum_kodu = $this->httpDurumKoduAl($headers);

                if ($this->son_http_durum_kodu >= 300 && $this->son_http_durum_kodu < 400) {
                    $location = $this->yonlendirmeLocationAl($headers);
                    if ($location) {
                        $sayi++;
                        $zincirler[] = [
                            'from' => $mevcut_url,
                            'to' => $location,
                            'status' => $this->son_http_durum_kodu
                        ];

                        $mevcut_url = $this->mutlakUrlYap($location, $mevcut_url);
                        $hedef_alan = parse_url($mevcut_url, PHP_URL_HOST);

                        // Alan uyumsuzluğu kontrolü
                        if ($orijinal_alan && $hedef_alan && $orijinal_alan !== $hedef_alan) {
                            $son_alan_uyumsuzlugu = true;

                            // Şüpheli TLD değişimi kontrolü
                            $orijinal_tld = $this->tldCikar($orijinal_alan);
                            $hedef_tld = $this->tldCikar($hedef_alan);
                            if (in_array($hedef_tld, $this->secenekler['supheli_tldler'])) {
                                $supheli_desen = true;
                            }
                        }
                    } else {
                        break;
                    }
                } else {
                    break;
                }

                // 1 saniye bekle
                if ($i < $max_yonlendirme - 1) {
                    sleep(1);
                }
            }
        } catch (Exception $e) {
            // Hata durumunda mevcut verileri kullan
        }

        $sonuc = [
            'yonlendirme_sayisi' => $sayi,
            'zincirler' => $zincirler,
            'supheli_desen' => $supheli_desen,
            'son_alan_uyumsuzlugu' => $son_alan_uyumsuzlugu,
        ];

        $this->onbellek[$onbellek_anahtari] = $sonuc;
        return $sonuc;
    }

    private function httpBaglamiOlustur(): array
    {
        return [
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: {$this->secenekler['kullanici_araci']}\r\n",
                'timeout' => $this->secenekler['zaman_asimi'],
                'follow_location' => false, // Manuel takip yapıyoruz
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ];
    }

    private function httpDurumKoduAl($headers): int
    {
        if (is_array($headers) && isset($headers[0])) {
            preg_match('/HTTP\/\d\.\d\s+(\d+)/', $headers[0], $matches);
            return isset($matches[1]) ? (int) $matches[1] : 200;
        }
        return 200;
    }

    private function yonlendirmeLocationAl($headers): ?string
    {
        if (is_array($headers)) {
            $location_keys = ['Location', 'location', 'LOCATION'];
            foreach ($location_keys as $key) {
                if (isset($headers[$key])) {
                    return is_array($headers[$key]) ? end($headers[$key]) : $headers[$key];
                }
            }
        }
        return null;
    }

    private function mutlakUrlYap(string $url, string $base_url): string
    {
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }

        $base_parts = parse_url($base_url);
        $base_scheme = $base_parts['scheme'] ?? 'http';
        $base_host = $base_parts['host'] ?? '';

        if (strpos($url, '/') === 0) {
            return $base_scheme . '://' . $base_host . $url;
        } else {
            $base_path = $base_parts['path'] ?? '';
            $base_dir = preg_replace('#/[^/]*$#', '', $base_path);
            return $base_scheme . '://' . $base_host . $base_dir . '/' . $url;
        }
    }

    private function whoisBilgiGetir(string $ana_makine): string
    {
        $onbellek_anahtari = 'whois_' . md5($ana_makine);
        if (isset($this->onbellek[$onbellek_anahtari])) {
            return $this->onbellek[$onbellek_anahtari];
        }

        $extension = strtolower(pathinfo($ana_makine, PATHINFO_EXTENSION));

        $whois_servers = array(
            "tr" => "whois.trabis.gov.tr",
            "com" => "whois.verisign-grs.com",
            "net" => "whois.verisign-grs.com",
            "org" => "whois.pir.org",
            "xyz" => "whois.nic.xyz",
            "info" => "whois.afilias.net",
            "biz" => "whois.biz",
            "io" => "whois.nic.io",
            // Diğer uzantılar için buraya ekleyebilirsiniz
        );

        // Uzantıya göre whois sunucusunu belirle
        $whois_server = isset($whois_servers[$extension]) ? $whois_servers[$extension] : 'whois.verisign-grs.com';

        $port = 43;

        $fp = @fsockopen($whois_server, $port, $errno, $errstr, 3); // Kısa timeout

        if (!$fp) {
            $this->onbellek[$onbellek_anahtari] = 'Whois bilgisi alınamadı.';
            return 'Whois bilgisi alınamadı.';
        }

        $query = $ana_makine . "\r\n";

        fwrite($fp, $query);

        $response = '';
        while (!feof($fp)) {
            $response .= fgets($fp, 128);
        }

        fclose($fp);

        $this->onbellek[$onbellek_anahtari] = $response;
        return $response;
    }

    private function alanYasiParseEt(string $whois_bilgi): ?int
    {
        if (strpos($whois_bilgi, 'Whois bilgisi alınamadı') !== false) {
            return null;
        }

        $desenler = [
            '/Creation Date:\s*([0-9]{4}-[0-9]{2}-[0-9]{2})/i',
            '/Created:\s*([0-9]{4}-[0-9]{2}-[0-9]{2})/i',
            '/created:\s*([0-9]{4}-[0-9]{2}-[0-9]{2})/i',
            '/Domain Create Date:\s*([0-9]{4}-[0-9]{2}-[0-9]{2})/i',
            '/Domain Registration Date:\s*([0-9]{4}-[0-9]{2}-[0-9]{2})/i',
            '/Registration Date:\s*([0-9]{4}-[0-9]{2}-[0-9]{2})/i',
            '/Registered on:\s*([0-9]{4}-[0-9]{2}-[0-9]{2})/i',
            '/Created on\.\.\.\.\.\.\.\.\.\.\.\.\.\.\.: ([0-9]{4}-[A-Za-z]{3}-[0-9]{2})/',
        ];

        foreach ($desenler as $desen) {
            if (preg_match($desen, $whois_bilgi, $eslesme)) {
                $tarih = strtotime($eslesme[1]);
                if ($tarih) {
                    $simdi = time();
                    $yas_gun = floor(($simdi - $tarih) / 86400);
                    return max(0, $yas_gun);
                }
            }
        }

        return null;
    }

    private function alanPopularitesiTahmin(string $ana_makine): int
    {
        $faktorler = [
            'alan_uzunlugu' => strlen($ana_makine) < 20 ? 1 : 0,
            'yaygin_kelimeler' => $this->yayginKelimeIcerirMi($ana_makine) ? 1 : 0,
            'tire_sayisi' => substr_count($ana_makine, '-') <= 2 ? 1 : 0,
            'rakam_icerir' => preg_match('/[0-9]/', $ana_makine) ? 0 : 1,
        ];

        return array_sum($faktorler);
    }

    private function yayginKelimeIcerirMi(string $ana_makine): bool
    {
        $yaygin_kelimeler = ['news', 'blog', 'shop', 'store', 'api', 'web', 'online', 'service', 'app', 'portal', 'platform', 'network', 'cloud', 'tech', 'digital', 'global', 'world', 'group', 'corp', 'inc', 'ltd'];
        $ana_makine_kucuk = strtolower($ana_makine);

        foreach ($yaygin_kelimeler as $kelime) {
            if (strpos($ana_makine_kucuk, $kelime) !== false)
                return true;
        }
        return false;
    }

    private function sertifikaAnaliz(string $ana_makine): array
    {
        $onbellek_anahtari = 'sertifika_' . md5($ana_makine);
        if (isset($this->onbellek[$onbellek_anahtari])) {
            return $this->onbellek[$onbellek_anahtari];
        }

        $sonuc = [
            'gecerli' => false,
            'suresi_dolmus' => true,
            'kendi_imzali' => true,
            'suresi_dolana_kadar_gun' => 0,
            'sertifika_veren' => 'bilinmiyor',
        ];

        try {
            // Domain kontrolü
            $ip = @gethostbyname($ana_makine);
            if ($ip === $ana_makine || !filter_var($ip, FILTER_VALIDATE_IP)) {
                return $sonuc;
            }

            $stream_context = stream_context_create([
                'ssl' => [
                    'capture_peer_cert' => true,
                    'capture_peer_cert_chain' => true,
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $socket = @stream_socket_client("ssl://{$ana_makine}:443", $errno, $errstr, 2, STREAM_CLIENT_CONNECT, $stream_context);
            if (!$socket) {
                return $sonuc;
            }

            $context = stream_context_get_params($socket);
            $cert = $context['options']['ssl']['peer_certificate'] ?? null;

            if ($cert) {
                $cert_info = openssl_x509_parse($cert);
                $sonuc['gecerli'] = true;
                $sonuc['suresi_dolmus'] = $cert_info['validTo_time_t'] < time();
                $sonuc['kendi_imzali'] = !isset($cert_info['issuer']['CN']) || $cert_info['issuer']['CN'] === $cert_info['subject']['CN'];
                $sonuc['suresi_dolana_kadar_gun'] = max(0, floor(($cert_info['validTo_time_t'] - time()) / 86400));
                $sonuc['sertifika_veren'] = $cert_info['issuer']['O'] ?? 'bilinmiyor';
            }

            fclose($socket);
        } catch (Exception $e) {
            // Sertifika alınamadı
        }

        return $sonuc;
    }

    private function dnsKayitKontrol(string $ana_makine): array
    {
        $kayitlar = [];
        $dns_records = @dns_get_record($ana_makine, DNS_ALL);

        if ($dns_records) {
            foreach ($dns_records as $record) {
                $type = $record['type'];
                if (!isset($kayitlar[$type])) {
                    $kayitlar[$type] = [];
                }
                $kayitlar[$type][] = $record;
            }
        }

        return $kayitlar;
    }

    private function httpBaslikAnaliz(string $url): array
    {
        $basliklar = [];
        $context = stream_context_create([
            'http' => [
                'method' => 'HEAD',
                'timeout' => 5, // Kısa timeout
                'user_agent' => $this->secenekler['kullanici_araci'],
                'follow_location' => 0,
            ],
        ]);

        try {
            // URL'den host çıkar
            $host = parse_url($url, PHP_URL_HOST);
            if (!$host) {
                return $basliklar;
            }

            // Domain kontrolü
            $ip = @gethostbyname($host);
            if ($ip === $host || !filter_var($ip, FILTER_VALIDATE_IP)) {
                return $basliklar;
            }

            $stream = @fopen($url, 'r', false, $context);
            if ($stream) {
                $meta = stream_get_meta_data($stream);
                $basliklar = $meta['wrapper_data'] ?? [];
                fclose($stream);
            }
        } catch (Exception $e) {
            // Başlık alınamadı
        }

        return $basliklar;
    }

    private function dnsKayitSayisi(string $ana_makine): int
    {
        $kayitlar = $this->dnsKayitKontrol($ana_makine);
        $toplam = 0;
        foreach ($kayitlar as $kayit_dizisi) {
            $toplam += count($kayit_dizisi);
        }
        return $toplam;
    }

    private function acikPortlariKontrol(string $ana_makine): array
    {
        $acik_portlar = [];
        $ip = @gethostbyname($ana_makine);
        if ($ip === $ana_makine || !filter_var($ip, FILTER_VALIDATE_IP)) {
            return $acik_portlar;
        }

        $yaygin_portlar = [21, 22, 25, 53, 80, 110, 143, 443, 993, 995, 3306, 8080];

        foreach ($yaygin_portlar as $port) {
            $fp = @fsockopen($ip, $port, $errno, $errstr, 1);
            if ($fp) {
                $acik_portlar[] = $port;
                fclose($fp);
            }
        }

        return $acik_portlar;
    }

    private function supheliPortlarAcikMi(array $acik_portlar): bool
    {
        $supheli_portlar = [22, 3306, 3389, 5900, 23, 445]; // SSH, MySQL, RDP, VNC, Telnet, SMB
        return count(array_intersect($acik_portlar, $supheli_portlar)) > 0;
    }

    private function urlNormalizeEt(string $url): ?string
    {
        $url = trim($url);
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'http://' . $url;
        }

        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        return $url;
    }

    private function sonucOlustur(array $sonuc, int $puan, string $karar, string $neden): array
    {
        $sonuc['puan'] = $puan;
        $sonuc['karar'] = $karar;
        $sonuc['nedenler'][] = $neden;
        return $sonuc;
    }

    private function tehditKontrol(string $ana_makine): array
    {
        $sonuc = [];

        if ($this->secenekler['virus_total_api_anahtari']) {
            $sonuc['virus_total'] = $this->virusTotalKontrol($ana_makine);
        }

        return $sonuc;
    }


    public function virusTotalKontrol(string $ana_makine): array
    {
        $url = 'https://www.virustotal.com/api/v3/domains/' . urlencode($ana_makine);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'x-apikey: ' . $this->secenekler['virus_total_api_anahtari'],
                'Accept: application/json'
            ],
            CURLOPT_TIMEOUT => 10,
        ]);

        $res = curl_exec($ch);
        $errno = curl_errno($ch);
        $err = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errno) {
            return [
                'guvenilirlik' => 0, // API başarısız, şüpheli kabul et
                'tespit_edildi' => true,
                'detaylar' => ['error' => 'curl_error', 'message' => $err]
            ];
        }

        $json = json_decode($res, true);
        if (!is_array($json) || !isset($json['data'])) {
            return [
                'guvenilirlik' => 0, // Geçersiz yanıt, şüpheli
                'tespit_edildi' => true,
                'detaylar' => ['error' => 'invalid_response', 'http_code' => $httpCode, 'body' => $res]
            ];
        }

        // Güvenlik: bazı VT yanıtlarında analysis istatistikleri bu alanda bulunur
        $attrs = $json['data']['attributes'] ?? [];
        $stats = $attrs['last_analysis_stats'] ?? null;
        $results = $attrs['last_analysis_results'] ?? null;

        $malicious = 0;
        $suspicious = 0;
        $harmless = 0;
        if (is_array($stats)) {
            $malicious = intval($stats['malicious'] ?? 0);
            $suspicious = intval($stats['suspicious'] ?? 0);
            $harmless = intval($stats['harmless'] ?? 0);
        }

        $total = $malicious + $suspicious + $harmless;
        $guvenilirlik = $total > 0 ? round(($harmless / $total) * 100) : 50;

        $tespit = ($malicious > 0 || $suspicious > 0 || $guvenilirlik < 70);

        // Detayları daraltıp döndürelim (çok büyük olabilir)
        $detaylar = [
            'last_analysis_stats' => $stats,
            // istersen belli vendor'ların sonuçlarını filtrele:
            'vendors_detected' => $this->extractVendorsDetecting($results),
            'raw' => $attrs
        ];

        return [
            'guvenilirlik' => $guvenilirlik,
            'tespit_edildi' => $tespit,
            'detaylar' => $detaylar
        ];
    }

    private function extractVendorsDetecting(?array $results): array
    {
        if (!$results || !is_array($results)) {
            return [];
        }
        $detecting = [];
        foreach ($results as $engine => $data) {
            if (isset($data['category']) && $data['category'] === 'malicious') {
                $detecting[] = $engine;
            }
        }
        return $detecting;
    }

    private function puanHesapla(array $ozellikler, array $tehdit_zekasi): float
    {
        $puan = 0;

        foreach ($this->secenekler['agirliklar'] as $ozellik => $agirlik) {
            if (isset($ozellikler[$ozellik])) {
                $deger = $ozellikler[$ozellik];
                if (is_bool($deger)) {
                    $puan += $deger ? $agirlik : 0;
                } elseif (is_numeric($deger)) {
                    $puan += $deger * $agirlik;
                }
            }
        }

        // Tehdit zekası puanları
        if (isset($tehdit_zekasi['virus_total']['guvenilirlik'])) {
            if ($tehdit_zekasi['virus_total']['guvenilirlik'] == 0) {
                $puan += 15; // API başarısız, şüpheli
            }
        }

        return max(0, min(100, $puan));
    }

    private function kararBelirle(float $puan): string
    {
        if ($puan >= $this->secenekler['phishing_esik']) {
            return 'phishing';
        } elseif ($puan >= $this->secenekler['supheli_esik']) {
            return 'supheli';
        } else {
            return 'temiz';
        }
    }

    private function kararBelirleGuveneGore(float $guven): string
    {
        if ($guven < 45) {
            return 'Tehlikeli'; // Tehlikeli
        } elseif ($guven < 60) {
            return 'Şüpheli'; // Şüpheli
        } elseif ($guven < 80) {
            return 'Dikkat'; // Güvenli gözüküyor fakat dikkat et
        } else {
            return 'Temiz'; // Güvenli
        }
    }

    private function guvenHesapla(array $ozellikler): float
    {
        $guven = 50; // Başlangıç güven

        // Pozitif faktörler
        if ($ozellikler['https_kullanir'])
            $guven += 20;
        if ($ozellikler['sertifika_analizi']['gecerli'])
            $guven += 15;
        if ($ozellikler['alan_yasi_gun'] > 365)
            $guven += 10;
        if ($ozellikler['whois_bilgi_mevcut'])
            $guven += 5;
        if ($ozellikler['guvenilir_tld'])
            $guven += 10;

        // Negatif faktörler - Başarısızlık cezaları
        if ($ozellikler['dns_basarisiz'])
            $guven -= 25; // DNS başarısızlığı ciddi şüphe
        if ($ozellikler['ssl_basarisiz'])
            $guven -= 15;
        if ($ozellikler['http_basarisiz'])
            $guven -= 20; // HTTP başarısızlığı ciddi şüphe
        if ($ozellikler['whois_basarisiz'])
            $guven -= 5;

        // Phishing göstergeleri - ciddi güven düşüşü
        if ($ozellikler['yazim_hatasi_puani'] > 0)
            $guven -= min(30, $ozellikler['yazim_hatasi_puani'] * 20); // Yazım hatası ciddi ceza
        if ($ozellikler['supheli_karakter_var'])
            $guven -= 25; // Şüpheli karakter değişimi ciddi ceza
        if ($ozellikler['marka_benzerligi'] > 0.5)
            $guven -= min(20, $ozellikler['marka_benzerligi'] * 30); // Yüksek marka benzerliği
        if ($ozellikler['idn_homograf'])
            $guven -= 30; // Homograf saldırısı çok ciddi
        if ($ozellikler['ip_ana_makinesi'])
            $guven -= 20; // IP direkt kullanımı şüpheli
        if ($ozellikler['supheli_tld'])
            $guven -= 15; // Şüpheli TLD
        if ($ozellikler['punycode_kullanildi'])
            $guven -= 10; // Punycode potansiyel risk
        if ($ozellikler['supheli_portlar_acik'])
            $guven -= 15; // Şüpheli portlar açık

        // Ek kontroller
        if ($ozellikler['yonlendirme_analizi']['yonlendirme_sayisi'] > 3)
            $guven -= 10; // Çok fazla yönlendirme
        if ($ozellikler['alt_alan_sayisi'] > 2)
            $guven -= 10; // Çok fazla alt domain
        if ($ozellikler['url_uzunlugu'] > 100)
            $guven -= 5; // Aşırı uzun URL
        if ($ozellikler['rakam_orani'] > 0.3)
            $guven -= 10; // Yüksek rakam oranı
        if ($ozellikler['entropi'] > 4.5)
            $guven -= 10; // Yüksek entropi
        if ($ozellikler['ozel_karakter_sayisi'] > 5)
            $guven -= 10; // Çok fazla özel karakter

        return min(100, max(0, $guven));
    }

    private function nedenlerOlustur(array $ozellikler, array $tehdit_zekasi): array
    {
        $nedenler = [];

        if ($ozellikler['ip_ana_makinesi'])
            $nedenler[] = 'IP adresi doğrudan ana makine olarak kullanılıyor - bu durum genellikle phishing sitelerinde görülür ve domain gizleme amaçlıdır';
        if ($ozellikler['punycode_kullanildi'])
            $nedenler[] = 'Punycode kodlaması kullanılıyor - uluslararası karakterli domainlerde homograf saldırısı riski taşır';
        if ($ozellikler['supheli_tld'])
            $nedenler[] = 'Şüpheli üst seviye domain (.xyz, .top, .club vb.) kullanılıyor - güvenilir siteler genellikle .com, .org, .net gibi köklü domainleri tercih eder';
        if ($ozellikler['idn_homograf'])
            $nedenler[] = 'Homograf saldırısı tespit edildi - benzer görünen Unicode karakterlerle gerçek domain taklit ediliyor (örn: rn yerine m)';
        if ($ozellikler['marka_benzerligi'] > 0)
            $nedenler[] = 'Bilinen marka isimlerine benzerlik tespit edildi - yazım hataları veya karakter değişimleri ile phishing girişimi olabilir';
        if ($ozellikler['yazim_hatasi_puani'] > 0)
            $nedenler[] = 'Yazım hataları veya karakter değişimleri tespit edildi (örn: g00gle, faceb00k) - klasik phishing domain maskeleme tekniği';
        if ($ozellikler['kimlik_bilgisi_var'])
            $nedenler[] = 'URL\'de kimlik bilgileri (password, login, token, key vb.) geçiyor - credential phishing veya session hijacking girişimi';
        if ($ozellikler['at_sembolu_var'])
            $nedenler[] = '@ sembolü kullanılıyor - URL\'de kullanıcı adı ve şifre girişimi, phishing sayfasına yönlendirme';
        if ($ozellikler['yonlendirme_analizi']['yonlendirme_sayisi'] > 3)
            $nedenler[] = 'Çok fazla yönlendirme (4+) tespit edildi - malware dağıtımı, tracking veya anti-analysis amaçlı kullanılabilir';
        if ($ozellikler['supheli_karakter_var'])
            $nedenler[] = 'Şüpheli karakter değişimleri tespit edildi (0=o, 1=l/i, 3=e, 4=a, 5=s vb.) - phishing domain maskeleme';
        if ($ozellikler['alt_alan_sayisi'] > 2)
            $nedenler[] = 'Çok fazla alt domain kullanılıyor (3+) - subdomain abuse tekniği ile detection bypass';
        if ($ozellikler['url_uzunlugu'] > 100)
            $nedenler[] = 'URL aşırı uzun (100+ karakter) - obfuscation, tracking parametreleri veya encoded malware içerebilir';
        if ($ozellikler['rakam_orani'] > 0.3)
            $nedenler[] = 'URL\'de yüksek oranlarda rakam kullanılıyor (%30+) - rastgele ID, encoding veya suspicious pattern';
        if ($ozellikler['entropi'] > 4.5)
            $nedenler[] = 'Yüksek entropi değeri - rastgele veya obfuscated içerik, potansiyel malware indikasyonu';
        if ($ozellikler['ozel_karakter_sayisi'] > 5)
            $nedenler[] = 'Çok fazla özel karakter kullanılıyor (5+) - encoding, injection veya obfuscation işareti';
        if (!$ozellikler['https_kullanir'])
            $nedenler[] = 'HTTPS protokolü kullanılmıyor - güvenli şifreli bağlantı yok, MITM saldırılarına açık';
        if ($ozellikler['dns_basarisiz'])
            $nedenler[] = 'DNS sorgusu başarısız - domain mevcut olmayabilir, kara listede veya malicious';
        if ($ozellikler['ssl_basarisiz'])
            $nedenler[] = 'SSL/TLS sertifikası doğrulanamadı - geçersiz, süresi dolmuş veya kendi imzalı sertifika';
        if ($ozellikler['whois_basarisiz'])
            $nedenler[] = 'WHOIS bilgileri alınamadı - domain gizlenmiş, yeni kayıtlı veya suspicious';
        if ($ozellikler['http_basarisiz'])
            $nedenler[] = 'HTTP bağlantısı kurulamadı - site erişilemez, down veya blocking';
        if ($ozellikler['supheli_portlar_acik'])
            $nedenler[] = 'Şüpheli portlar açık (SSH:22, MySQL:3306, vb.) - potansiyel güvenlik açığı veya unauthorized access';

        // Tehdit zekası nedenleri
        if (isset($tehdit_zekasi['virus_total']) && $tehdit_zekasi['virus_total']['tespit_edildi']) {
            $nedenler[] = 'VirusTotal taramasında tehdit tespit edildi - birden fazla antivirüs motoru tarafından kötü amaçlı olarak işaretlendi';
        }

        return $nedenler;
    }

    private function kimlikBilgisiVarMi(string $url): bool
    {
        return preg_match('/(password|pwd|pass|login|signin|credential|token|key|secret)/i', $url);
    }

    private function ipAdresiMi(string $ana_makine): bool
    {
        return filter_var($ana_makine, FILTER_VALIDATE_IP) !== false;
    }

    private function tehditkontrolu(): void
    {
        // Tehdit zekası kaynaklarını başlat
        $this->tehdit_zekasi_kaynaklari = [
            'local_blacklist' => [],
            'external_feeds' => [],
        ];
    }
}