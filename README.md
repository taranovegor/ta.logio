# ta.logio

Realizace Controlleru s podporou dvou Driverů (MySQL, ElasticSearch).

Vzhledem k tomu, že drivery mají různé rozhraní, bylo rozhodnuto vytvořit IProductProvider, který umožňuje skrýt detaily realizace konkrétního driveru od uživatelů.

Pro cachování bylo vytvořeno rozhraní ICache (v reálném projektu bych preferoval využití CacheInterface PSR-16), také byla vytvořena primitivní realizace FileCache. Vzhledem k tomu, že ICache budou teoreticky využívat i jiné servisy, bylo rozhodnuto vytvořit dekorátor NamespacedCache, který přidává namespace před klíčem CacheItem. ICounter je určen pro sčítání jakéhokoliv inkrementu a obsahuje podobnou logiku jako ICache.

Pro splnění potřeby cachování a sčítání dotazů k produktu byly vytvořeny třídy CachingProductProvider a CountingProductProvider, implementující základní IProductProvider.

S ohledem na to, že servisy musí být správně zkonstruovány (např. CountingProductProvider musí být před CachingProductProvider), byl vytvořen config/services.php s příkladem konfigurace kontejneru. Stejný config umožňuje přepnout zdroj dat mezi ElasticSearch a MySQL zakomentováním jednoho řádku, controller ani ostatní servisy se nemění.

Ohledně CountingProductProvider bych chtěl dodat, že dalším možným způsobem by bylo využití EventSubscriberu, který by umožnil sčítání konkrétních spotřebitelů, místo toho aby sčítal všechna volání metody provide.

Celkem, flow obdržení detailů produktu vypadá takto:
```
ProductController::detail($id)
|- CountingProductProvider::provide($id) // ICounter::increment($id) - pred cache hit
 |- CachingProductProvider::provide($id) // ICache::get($id) pokud existuje, jinak -> IProductProvider::provide($id)
  |- ElasticSearchProductProvider::provide($id) | MySQLProductProvider::provide($id)
   |- IElasticSearchDriver::findById($id) | IMySQLDriver::findProduct($id)
```
