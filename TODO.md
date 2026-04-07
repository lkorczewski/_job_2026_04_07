## Opis zadania do wykonania

### Założenia ogólne

- programista do pracy powinien wykorzystywać środowisko bazujące na systemie UNIX (zalecamy wykorzystanie dystrybucji opartej o Linux Debian)
- projekt wykorzystuje framework Symfony w wersji 6.4 LTS oraz PHP w wersji 8.4
- na potrzeby wykonania zadania projekt posiada gotowe do wykorzystania komponenty: `PostgreSQL`, `Redis` oraz `PHP FPM` + `nginx` (nie jest wymagane wykorzystywanie istniejącej architektury, można wykorzystać inne bazy danych np. `MariaDB` czy inne systemu typu key-value store np. `etcd` - należy wtedy jednak dostosować istniejący kod do wykorzystanych rozwiązań)
- wszystkie komponenty systemu zbudowane zostały w oparciu o technologię Docker
- w pliku `README.md` znajduje się uproszczona instrukcja uruchomienia systemu
- projekt posiada wstępnie skonfigurowane komponenty Symfony niezbędne do wykonania zadania, jednak może zaistnieć potrzeba zmiany lub aktualizacji niektórych elementów konfiguracji
- projekt wykorzystuje narządzie `yarn` jako menadżer pakietów bibliotek frontend'owych oraz narządzie `webpack` w celu kompilacji i minimalizacji plików Javascript / CSS
- do projektu dołączone zostały biblioteki `bootstrap` oraz `datatables` w celu ułatwienia pracy nad częścią interfejsu webowego (nie jest wymagane ich wykorzystanie, programista może wykorzystać dowolne inne biblioteki oparte o licencję open source)
- dodatkowo w projekcie zostały utworzone elementy `macro` oraz `embed` zawierające gotowe elementy interfejsu graficznego do wykorzystania podczas pracy (można je znaleźć w katalogu `src/templates/components/`)
- kod projektu może zawierać błędy powodujące problemy występujące po uruchomieniu go w wersji nie zmienionej - jest to zamierzone działanie, programista w razie problemów powinien sam być w stanie rozwiązać ewentualnie napotkane problemy
- projekt posiada skonfigurowany komponent `symfony/security` w celu autoryzacji użytkownika, dodatkowo do projektu dołączony został skrypt DataFixture (bazujący na bundlu `DoctrineFixturesBundle`) tworzący konta dwóch użytkowników z odpowiednimi uprawnieniami (co jest niezbędne do wykonania zadania)
- login i hasło dla użytkowników, o których mowa w powyższym punkcie programista powinien uzyskać analizując istniejący kod źródłowy
- do projektu dołączone zostały testy jednostkowe oraz integracyjne, których pozytywny wynik oznacza poprawne wykonanie zadania
- programista może (a nawet powinien) przeanalizować założenia zawarte w testach dostarczonych razem z projektem w celu implementacji wymaganych funkcjonalności, jednak nie może w żaden sposób ich modyfikować w celu uzyskania pozytywnego wyniku
- pozytywny wynik testów można uzyskać nawet w wypadku niewykonania wszystkich zadań opisanych w poniższym paragrafie, jednak wykonanie ich wszystkich będzie dodatkowo punktowane

### Opis zadania

Celem zadania jest sprawdzenie umiejętności posługiwania się technologią PHP oraz framework'iem Symfony, programista powinien skupić swoją uwagę na jakości i architekturze tworzonego kodu PHP, a nie warstwie wizualnej interfejsu użytkownika (HTML / CSS / JS )

#### Funkcjonalności do implementacji:

1. Utworzenie klas umożliwiających przechowywanie w bazie danych informacji o walutach oraz ich kursach na bazie informacji udostępnianych poprzez otwarte API Narodowego Banku Polskiego (encje Doctrine oraz pliki migracji) - więcej informacji o API znajduje się w paragrafie poniżej
2. Umożliwienie wykonywania operacji CRUD dla użytkowników posiadających rolę `ROLE_USER` oraz `ROLE_ADMIN`
    - Operacja `Currency Create`:
      - możliwość dodania do bazy danych waluty podając jej nazwę oraz kod 
      - możliwość powrotu do listy walut
    - Operacja `Currency Read`:
      - możliwość wylistowania wszystkich walut zapisanych w bazie danych w postaci tabelarycznej
      - lista powinna mieć możliwość paginacji danych (wybór ilości elementów na stronę, zmiana strony, liczba aktualnie wyświetlanego zakresu danych)
      - możliwość filtrowania wyników po nazwie, kodzie oraz ostatnim kursie waluty
      - możliwość posortowania wyników po każdej kolumnie z danymi waluty
      - możliwość przejścia na widok tworzenia nowej waluty `Currency Create`
      - możliwość przejścia na widok importu waluty z API NBP `NBP List`
      - możliwość podglądu informacji o pojedynczej walucie (nazwa, kod) wraz z lista wszystkich dostępnych kursów historycznych (data + kurs w PLN)
   - Operacja `Currency Update`:
     - możliwość edycji waluty (nazwa, kod, opcjonalnie: historyczne kursy)
     - możliwość powrotu do listy walut
   - Operacja `Currency Delete`:
     - możliwość usunięcia waluty z bazy danych
3. Integracja z API Narodowego Banku Polskiego (NBP) - **wszystkie poniższe operacje powinny być możliwe do wykonania tylko przez użytkownika posiadającego rolę `ROLE_ADMIN`**
   - Operacja `NBP List`:
     - możliwość wylistowania wszystkich walut dostępnych w API NBP w postaci tabelarycznej
     - lista powinna mieć możliwość paginacji danych (wybór ilości elementów na stronę, zmiana strony, liczba aktualnie wyświetlanego zakresu danych)
     - możliwość filtrowania wyników po nazwie, kodzie oraz ostatnim kursie waluty
     - możliwość posortowania wyników po każdej kolumnie z danymi waluty
     - możliwość dodania nowej waluty do systemu (`NBP Add`) wraz z informacją o jej kursie dla ostatnich 30 dni
     - możliwość powrotu na widok listy walut dostępnych w systemie `Currency List`
       > zalecamy wykorzystanie w tym miejscu komponentu `symfony/http-client`
   - Operacja `NBP Add`:
     - dane powinny być pobierane z API NBP dla ostatnich 30 dni
     - system powinien wspierać pobieranie danych zarówno w formacie JSON, jak i w formacie XML (w tym celu w projekcie przygotowana została specjalna zmienna środowiskowa `NBP_API_FORMAT` przy pomocy której powinno dać się przestawić system w tryb pracy na danych otrzymywanych w formacie `json` lub `xml`)
     - dodawana waluta powinna być walidowana - system nie powinien dopuszczać tworzenia duplikatów (bazując na kodzie waluty)
       > zalecamy wykorzystanie w tym miejscu komponentu `symfony/messenger` oraz `symfony/validator`
   - Pamięć tymczasowa (cache):
     - system nie powinien wykonywać tych samych zapytań do API NBP, jeżeli posiada wymagane informacje w pamięci podręcznej (zalecany wykorzystanie tutaj komponentu Redis)
     - dane w pamięci podręcznej powinny być przechowywane do godziny `23:59:59` dnia, w którym wykonano zapytanie do API NBP
4. Komenda konsolowa umożliwiająca import waluty z API NBP poprzez terminal
   - komenda powinna posiadać sygnaturę: `app:currency:create [CURRECY_CODE]`
   - działanie komendy powinno być jednakowe z działaniem operacji `NBP Add` z punktu 3.
   - nie jest wymagana obsługa pamięci podręcznej (cache) na poziomie komendy konsolowej
5. Implementacja CompilerPass
   - w celu implementacji warunkowego przełączania trybu pracy aplikacji (praca na danych w formacie XML lub JSON, o której mowa w punkcie 3. Operacja `NBP Add`) należy utworzyć własny CompilerPass, który utworzy w cache aplikacji serwis implementujący interfejs `NbpApiInterface` i doda do niego referencje do serwisów obsługujących konwersję danych z formatów JSON/XML (serwisy te powinny implementować interfejs `NbpApiLoaderInterface`) 

### Informacje o API Narodowego Banku Polskiego

- Dokumentacja API: [https://api.nbp.pl/](https://api.nbp.pl/)
- Endpoint pozwalający pobrać aktualne kursy dostępnych walut: https://api.nbp.pl/api/exchangerates/tables/A?format=json
- Endpoint pozwalający pobrać historyczne dane o kursie wybranej waluty: https://api.nbp.pl/api/exchangerates/rates/A/usd/2025-03-01/2025-03-11/?format=json

### Zalecenia dotyczące wykorzystania komponentów Symfony

Zalecamy, aby do pracy nad aplikacją wykorzystać poniższe komponenty:

- https://symfony.com/components/HttpKernel
- https://symfony.com/components/Translation
- https://symfony.com/components/Console
- https://symfony.com/components/Routing
- https://symfony.com/components/HttpClient
- https://symfony.com/components/Cache
- https://symfony.com/components/Serializer
- https://symfony.com/components/Validator
- https://symfony.com/components/Security%20Bundle
- https://symfony.com/components/Form
- https://symfony.com/components/Messenger
- https://symfony.com/components/ORM%20Pack

### Przykładowe ekrany aplikacji

#### Ekran logowania

![image](docs/images/login.png)

#### Lista walut w systemie

![image](docs/images/list.png)

#### Tworzenie nowej waluty

![image](docs/images/create.png)

#### Edycja istniejącej waluty

![image](docs/images/update.png)

#### Podgląd istniejącej waluty

![image](docs/images/view.png)

#### Brak dostępu

![image](docs/images/403.png)

#### Lista walut dostępnych w API NBP

![image](docs/images/nbp_list.png)

#### Komunikat informujący o poprawnym imporcie waluty do systemu z danych z API NBP

![image](docs/images/nbp_add_flash.png)

#### Komunikat informujący o nieudanym imporcie waluty do systemu z danych z API NBP z powodu istnienia już waluty w tym samym kodzie

![image](docs/images/nbp_list_duplicate.png)

#### Wynik poprawnego wykonania wszystkich testów dostarczonych w projekcie

![image](docs/images/phpunit.png)