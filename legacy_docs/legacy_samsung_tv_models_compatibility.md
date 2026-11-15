**Compatibilité du plugin**

Plugin pour télécommander les Smart Tv Samsung.

| Modèles | Support | Mode | Port | SSL | WOL | Samsung Software | Year | Incompatibles |
|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---|
| Série C | Oui | socket | 55000 | — | Non | Legacy | 2014 | C6200 |
| Série D | Oui | socket | 55000 | — | Non | Legacy | &lt; 2014 | D450 |
| Series E(S/H) | Oui | socket | 55000 | — | Non | Legacy | &lt; 2014 | E450 |
| Série F | Oui | socket | 55000 | — | Non | Legacy | &lt; 2014 | F4000 |
| Série H | Non | — | — | code Pin | Non | — | 2014 | — |
| Série J | Oui | — | — | code Pin | Non | Tizen | 2015 | J4xxx, J50xx, J51xx, J52xx, J53xx, UNxxJ6200, J6201, J6203, J620D |
| Série K | Oui | webSocket | 8001 | — | Oui | Tizen | 2016 | — |
| Série K * | Oui | webSocket | 8002 | SSL | Oui | Tizen | 2016 | — |
| Série M/Qled | Oui | webSocket | 8001 | — | Oui | Tizen | 2017 | Mxxx5, MUxxx5 |
| Série M/Qled * | Oui | webSocket | 8002 | SSL | Oui | Tizen | 2017 | Mxxx5, MUxxx5 |
| Série N * | Oui | webSocket | 8002 | SSL | Oui | Tizen | 2018 | Nxxx3, NUxxx3 |
| Série R * | Oui | webSocket | 8002 | SSL | Oui | Tizen | 2019 | Rxxx3, RUxxx3 |

* Depuis octobre 2018, les modèles Tizen utilisent une connexion SSL sur le port 8002.
* Certains modèles ne sont pas supportés ; voir la liste ci-dessus.
* Le plugin prend en charge le WOL (Wake-on-LAN, allumage du téléviseur depuis le réseau).
