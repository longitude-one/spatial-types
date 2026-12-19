# Changelog

All notable changes to this project will be documented in this file. See [commit-and-tag-version](https://github.com/absolute-version/commit-and-tag-version) for commit guidelines.

## 1.0.1 (2026-12-19)

### 🐛 Bug Fixes — 1.0.1

* Namespaces fixed ([b64d4d7](https://github.com/longitude-one/spatial-types/commit/b64d4d7657422743f1fbf147a73575a319965bf8))

## 1.0.0 (2026-12-14)

### ⚠ ⚠ BREAKING CHANGES — 1.0.0

* **types:** collections containing only EMPTY members now return true from isEmpty(), as explicitly approved in Story #65. Stored member count, order and identities are preserved.
* CurveInterface now requires getStartPoint(), getEndPoint(), and isClosed(). The Product Owner explicitly approved this API and compatibility change before 1.0.0 for story #25.
* **types:** equalsTo and dependent closure and simplicity checks now treat equivalent integer and float ordinates as equal, as approved for Story #64 before 1.0.0.
* **types:** Former concrete spatial class names are removed without aliases. Copy operations now belong to ImmutableSpatialInterface
  and immutable type contracts; factories return immutable contracts.
* **exceptions:** InvalidFamilyException, InvalidSridException and RangeException in LongitudeOne\SpatialTypes\Exception
  are removed without compatibility aliases. Consumers must remove obsolete references or own their application-specific exceptions.
* **factories:** move internal classes into Internal directory
* **types:** Mutable composites now reject component objects whose coordinate layout differs from the receiver with InvalidDimensionException instead of retaining mixed layouts.
* **types:** remove geometric predicates
* **types:** remove isLine() geometric predicate
* **types:** Remove LongitudeOne\SpatialTypes\Validator and automatic geometry, member compatibility, geographic numeric
  range and spatial-reference validity checks. Consumers must validate functional geometry rules explicitly.
* spatial-core 1.2 or newer is now required instead of 1.1.
* **types:** Third-party ImmutableSpatialInterface implementations must implement copy(): static with reference-preserving deep-copy semantics.

### ✨ New Features — 1.0.0

* Add documentation for instantiable spatial types and update internal class descriptions ([3bba3a2](https://github.com/longitude-one/spatial-types/commit/3bba3a23ee87bf42559c1b1450674d5f9a0db7fe))
* Add PolyhedralSurface classes for 3D and 4D geometries ([941cdcc](https://github.com/longitude-one/spatial-types/commit/941cdccbea940f3b997e0fbbd886d9b0e1ba11d1))
* Add spatial reference validation with SameSpatialReference constraint and validator ([837d9da](https://github.com/longitude-one/spatial-types/commit/837d9daefa911d7722ba4bf6917d4e15ac0032f5))
* add support for 4D spatial types (XYZM) in geographic and geometric factories ([57490ff](https://github.com/longitude-one/spatial-types/commit/57490ff2fca3d1160cf2bf9304e3de70e64bd440))
* Add support for empty geometries and points ([afe6630](https://github.com/longitude-one/spatial-types/commit/afe6630ed8063c77b14cbd1d84bba2643f79b3db))
* Add support for three-dimensional measure (XYM) spatial types and update related tests ([c9debd0](https://github.com/longitude-one/spatial-types/commit/c9debd09d83a80023a767409671b02acfde94baf))
* Add three-dimensional spatial types with XYM layout ([0794c4c](https://github.com/longitude-one/spatial-types/commit/0794c4c955aafd0bd5558740fc3f1eb07fc58cb3))
* Add validation for consecutive duplicate points in line strings ([f776eb6](https://github.com/longitude-one/spatial-types/commit/f776eb6cdd38f95b53561f7411670e2e0be9ff4c))
* Add withArrayOfCoordinates method to LineString and Polygon; implement tests for coordinate replacement ([971e38c](https://github.com/longitude-one/spatial-types/commit/971e38c07babafb2009c95757d41af679054f12a))
* Add withLineString method to Polygon and MultiLineString interfaces; implement deep copy logic for ring and line replacements ([0824a8f](https://github.com/longitude-one/spatial-types/commit/0824a8fb3868e010dc4304a774b92714038027b5))
* Add withPoint method to LineString and Polygon interfaces; implement deep copy logic for point replacement ([5b8c4b6](https://github.com/longitude-one/spatial-types/commit/5b8c4b652c4dbe8b5ada0b6c6eb29c79cf06726c))
* Add withPoint method to MultiLineString interface; implement deep copy logic and add corresponding tests ([10ab218](https://github.com/longitude-one/spatial-types/commit/10ab218207af594778180abe672da033fcfa81fe))
* Add withPoint method to MultiPoint interface and implement deep copy logic; add tests for point replacement ([01789c6](https://github.com/longitude-one/spatial-types/commit/01789c6393185b48136331c0cc4c87154b8931b2))
* Add withSrid method to LineStringInterface and implement in AbstractLineString; add tests for SRID handling ([4b7c4bf](https://github.com/longitude-one/spatial-types/commit/4b7c4bf81908de1ea5a2f0b65f012f1bf178a878))
* **builder:** add reusable spatial creation context ([b8f456f](https://github.com/longitude-one/spatial-types/commit/b8f456f7a95dac357960041fd9aa4e99b2b67c94))
* Enhance immutability of Point with withSrid method and add tests for SRID handling ([bb56d31](https://github.com/longitude-one/spatial-types/commit/bb56d31de738469720c8523105d0015e9c52e0b2))
* expose spatial type implementation status ([0c9cdef](https://github.com/longitude-one/spatial-types/commit/0c9cdefdd75b4d672120d7c72e5d5469f79cf73f))
* Expose the Coordinate Dimension of Spatial Objects ([e177f47](https://github.com/longitude-one/spatial-types/commit/e177f47c7617e31cd0f19fbe68ea902f78fa5781))
* **factory:** add public factories with shared mutability mode ([b0d22bd](https://github.com/longitude-one/spatial-types/commit/b0d22bdefdb552ec286aea8c9c91fed8c0afe90d))
* **hydrators:** Introduce CoordinatesHydrator and SpatialArrayHydrator for improved spatial data handling ([ba36908](https://github.com/longitude-one/spatial-types/commit/ba36908c79e3d1cfe75e4edf7b80b8339642cd9f))
* implement circular strings and common curve interface ([d6e57a5](https://github.com/longitude-one/spatial-types/commit/d6e57a5106026782b021289f79d5c7959f2b7616))
* implement compound curves and common curve endpoints ([8cd96f9](https://github.com/longitude-one/spatial-types/commit/8cd96f92de562d7cd6fd59b2c405408c6a831d23))
* implement empty point rejection in AbstractLineString and add regression tests for MultiPoint ([b8a589b](https://github.com/longitude-one/spatial-types/commit/b8a589b9725c4278a96cdb1b24186b16d79b6d1b))
* Implement linear ring validation with Symfony constraints ([01ed31f](https://github.com/longitude-one/spatial-types/commit/01ed31f1df9618e27c995218629825c37bc15adf))
* Implement withElement method in AbstractCollection; add tests for deep copy behavior in GeometryCollection ([d9352e3](https://github.com/longitude-one/spatial-types/commit/d9352e350e6c75f568cf516929712f8afce91dcb))
* Implement withPoint, withLineString, and withPolygon methods in MultiPolygon interface; add tests for deep copy behavior ([5f4d539](https://github.com/longitude-one/spatial-types/commit/5f4d53972646e970873f5a67f08309163ff74f91))
* Implement withSrid method across spatial types and add tests for SRID handling ([0df9421](https://github.com/longitude-one/spatial-types/commit/0df942175d0fd9a3ee53add39b7b1e891cbae195))
* Introduce Coordinates value object and enhance Point interface with coordinate handling methods ([1f4a831](https://github.com/longitude-one/spatial-types/commit/1f4a8310328757c566975f13e1b0ee94d1118e91))
* Introduce DefaultSpatialFactory and refactor spatial factories for improved spatial type creation ([a0a4a5d](https://github.com/longitude-one/spatial-types/commit/a0a4a5d0f1b5d34edf6bc3f6d923748426684e6f))
* Introduce dimension validation with SameDimension constraint and refactor dimension checks in spatial types ([bf85a9c](https://github.com/longitude-one/spatial-types/commit/bf85a9cea0993aecfdd38e0fa337fcaca0e9b635))
* Introduce Triangle type and validation ([3c76c39](https://github.com/longitude-one/spatial-types/commit/3c76c39bb1e64eb8eb7ab6c40da9c08dcae3dee4))
* **points:** preserve partially null ordinates ([2cb4af6](https://github.com/longitude-one/spatial-types/commit/2cb4af65ee8451cf5b784a4bcd0de81ad079992a)), references [#36](https://github.com/longitude-one/spatial-types/issues/36)
* Refactor family validation logic and introduce SameFamily constraint and validator ([0cf7fa9](https://github.com/longitude-one/spatial-types/commit/0cf7fa9f0d42d84fd8ce1ea5d3a5b9ebc18cc34c))
* Refactor spatial factory resolution to use DefaultSpatialFactoryRegistryFactory and remove SpatialFamilyFactoryResolver ([47ada31](https://github.com/longitude-one/spatial-types/commit/47ada3198989a18b3f8ea6cc9550aabedb12f8c6))
* refactor spatial types to directly assign SRID in constructors ([c59cede](https://github.com/longitude-one/spatial-types/commit/c59cede8c4d80c14a7c3b93e2dac6ea5f752d093))
* Remove coordinate setter methods ([0409dfb](https://github.com/longitude-one/spatial-types/commit/0409dfb5be443e07d7e1a56609bcda8b3123516e))
* remove SRID setter and directly assign SRID in constructors ([7fa272b](https://github.com/longitude-one/spatial-types/commit/7fa272b3eebdf437ff011776409b4d44f714056c))
* Simple line string validators ([45bd888](https://github.com/longitude-one/spatial-types/commit/45bd8882f2e646a9df151571a53683caca078245))
* Spatial Reference System added ([1f79793](https://github.com/longitude-one/spatial-types/commit/1f79793484e4a7d1a46ef5a6c52c7229924b5c41))
* SpatialContext introduced ([3ee4935](https://github.com/longitude-one/spatial-types/commit/3ee4935d967799b9517e7a57063662862efc8a73))
* **types:** add mutable points and declared context editing ([f66c2e2](https://github.com/longitude-one/spatial-types/commit/f66c2e223e963538ffc400d96de3ab1a160ac205))
* **types:** edit mutable compound curves in place ([b865d14](https://github.com/longitude-one/spatial-types/commit/b865d14bf4b6e2369f71b4903f1a7b0d0d849e98))
* **types:** edit mutable line strings and circular arcs ([34b35ba](https://github.com/longitude-one/spatial-types/commit/34b35ba6febd877a5f64b2bd2a0501abcc16bb72))
* **types:** edit mutable multi-objects and spatial collections ([7e7287e](https://github.com/longitude-one/spatial-types/commit/7e7287e662c5c17cedfe5a95e0d1516665d7f51b))
* **types:** edit mutable polygons and triangles in place ([60fd333](https://github.com/longitude-one/spatial-types/commit/60fd333fd695168e2f3b7a68ac317c9eacf57d36))
* **types:** edit mutable polyhedral surfaces in place ([346ab8a](https://github.com/longitude-one/spatial-types/commit/346ab8a87c4fdd9a6efd1df071d3c633398c61b9))
* **types:** name immutable variants and separate shared contracts
  ([5e226a8](https://github.com/longitude-one/spatial-types/commit/5e226a8673a629f4a83a04585dab8f5ef4ea0c04)),
  references [#39](https://github.com/longitude-one/spatial-types/issues/39)
* **types:** require reference-neutral immutable copies ([83ea156](https://github.com/longitude-one/spatial-types/commit/83ea1563dac77ced56fa9091a3040c2bf1dde39c))
* Update documentation for instantiable spatial types and refine MultiPolygonInterface comments ([afbb1d0](https://github.com/longitude-one/spatial-types/commit/afbb1d052f52e78a34f03a76f61f615b0c1e6984))
* Update geo-parser version to ^4.1 and add regression tests for issues
  [#1](https://github.com/longitude-one/spatial-types/issues/1)
  and [#2](https://github.com/longitude-one/spatial-types/issues/2)
  ([2454859](https://github.com/longitude-one/spatial-types/commit/245485968c376bbbc2094d0004445a7afc7b12cd))
* Update tests to use new 3D point and polygon classes for improved dimension handling ([4083725](https://github.com/longitude-one/spatial-types/commit/40837251d5a677ca662f00b9d3ba8aaa40a55b03))

### 🐛 Bug Fixes — 1.0.0

* Fix issue [#1](https://github.com/longitude-one/spatial-types/issues/1) ([ca54495](https://github.com/longitude-one/spatial-types/commit/ca54495507ebffc05b3b9b91904af4aa771c57ec))
* **builder:** normalize incompatible component additions ([aa1ef87](https://github.com/longitude-one/spatial-types/commit/aa1ef87e441c8d49e1a4d28286f6ef60e6626ab4))
* **ci:** Fix badge and codecov base ([72dd6f8](https://github.com/longitude-one/spatial-types/commit/72dd6f811806872d69350f797f117be8ada0ac55))
* classify spatial-core 1.3 geometry types ([5850b94](https://github.com/longitude-one/spatial-types/commit/5850b94c525ce1a421fdb27d18008a647b1d88b2))
* compare circular arc points numerically ([78d2611](https://github.com/longitude-one/spatial-types/commit/78d261155a3cbf6806a4a0cc180407010e738f4e))
* **composer:** Remove unused dependencies ([2bf53c2](https://github.com/longitude-one/spatial-types/commit/2bf53c2d50aa45897c357d6a76b08adbef4c01ec))
* **curves:** preserve null component ordinates ([084a6aa](https://github.com/longitude-one/spatial-types/commit/084a6aa6551e89fffab99a166f7ac0cea1af7725)), references [#36](https://github.com/longitude-one/spatial-types/issues/36)
* Namespace names didn't match the PSR-4 project structure ([f4d07da](https://github.com/longitude-one/spatial-types/commit/f4d07da06d6adddb47e7f7f7a13d16550453de97))
* **quality:** Fix phpcsfixer ([0a89c30](https://github.com/longitude-one/spatial-types/commit/0a89c3011049c255c61b5e4eeb4f7ae54e248a60))
* **quality:** Update PHPCS Rules ([fbb8eb5](https://github.com/longitude-one/spatial-types/commit/fbb8eb58bbc74549dd24019388e895799bd7ad10))
* reject undefined spatial implementation status ([12a32b5](https://github.com/longitude-one/spatial-types/commit/12a32b5bf037d4b5c6cd9d0fc1fc60f8a2ef0967))
* Remove 's' ([9fe0204](https://github.com/longitude-one/spatial-types/commit/9fe02045165012292f87e195c8fb1725ae9a0019))
* **types:** check dimensions before editing circular arcs ([3eff962](https://github.com/longitude-one/spatial-types/commit/3eff962d7d4de0bac6137a4ca52fc18761f3834c))
* **types:** classify lines with exactly two points ([13ccd77](https://github.com/longitude-one/spatial-types/commit/13ccd77da0782ea38448c4413e619941ed7a2fe0))
* **types:** compare mixed numeric ordinates without rounding ([66bea45](https://github.com/longitude-one/spatial-types/commit/66bea455e56617c74f4d2a2b92cabd61fb4c8d22))
* **types:** compare numeric point ordinates by value ([c9f7d27](https://github.com/longitude-one/spatial-types/commit/c9f7d27fa60411d7863b93ef1d7f46e1839199b4))
* **types:** distinguish mutable lines from closed paths ([27ac6d4](https://github.com/longitude-one/spatial-types/commit/27ac6d4378223724d52e178ff1195e0f1c3a813a))
* **types:** enforce mutable component dimensions ([928295c](https://github.com/longitude-one/spatial-types/commit/928295cccc7fba974259fbb97917991c7d065d5b)), closes [#78](https://github.com/longitude-one/spatial-types/issues/78)
* **types:** normalize crossing orientation calculations ([0f80564](https://github.com/longitude-one/spatial-types/commit/0f80564cba7b14dfab2d8d2e0d58248214bef5bb))
* **types:** normalize incompatible component exceptions ([6ad2c71](https://github.com/longitude-one/spatial-types/commit/6ad2c71281ec1cee99336fb813a27076ec45d847))
* **types:** preserve component references in immutable copies ([96e6369](https://github.com/longitude-one/spatial-types/commit/96e636987d94b79ecd7f283bfb80b105bc376f8d))
* **types:** preserve empty multiline members and references
  ([8c3e76f](https://github.com/longitude-one/spatial-types/commit/8c3e76f2855e2e0c0762ffc3750580ff280d36d1)),
  references [#9](https://github.com/longitude-one/spatial-types/issues/9)
* **types:** reject approved non-simple representations ([f72eeb9](https://github.com/longitude-one/spatial-types/commit/f72eeb9d2e23e60f95471e323e0601942d08130f))
* **types:** reject cyclic mutable collection membership ([1f0d975](https://github.com/longitude-one/spatial-types/commit/1f0d975c73556d2f68e77aaadfbf3ac64bbd6cc6))
* **types:** report collections of empty members as empty ([3e5464a](https://github.com/longitude-one/spatial-types/commit/3e5464aa8efc3126b607554859d8be6d61826535))
* update default SRID handling in spatial types ([6e9427a](https://github.com/longitude-one/spatial-types/commit/6e9427a422396ffab68c0381ad6c84f842086808))
* Upgrade geo-parser version and correct test case expectation for string conversion ([c547af7](https://github.com/longitude-one/spatial-types/commit/c547af7a467523216e75c246ba07be59491ac8bf))

### ♻️ Refactoring — 1.0.0

* **api:** define public and internal symbol boundary ([d2c8311](https://github.com/longitude-one/spatial-types/commit/d2c8311274c3ca2409e0cf7640212bb1f88d832a)), references [#57](https://github.com/longitude-one/spatial-types/issues/57)
* **exceptions:** remove unused public exception classes ([#87](https://github.com/longitude-one/spatial-types/issues/87)), references [#86](https://github.com/longitude-one/spatial-types/issues/86)
* **factories:** move internal classes into Internal directory ([4c7e21c](https://github.com/longitude-one/spatial-types/commit/4c7e21c9f65d884ae7d53fcdcba709e8773cf99b))
* **factories:** Refactor spatial factories to use specialized factory classes ([f28a692](https://github.com/longitude-one/spatial-types/commit/f28a6929150c0ab1f41d41f50f1817bc28961068))
* **factory:** place hydrators under internal factory namespace
  ([3a5a873](https://github.com/longitude-one/spatial-types/commit/3a5a8731a47e7b8bb9140421767f24f993a1dbdc)),
  references [#57](https://github.com/longitude-one/spatial-types/issues/57)
* **factory:** relocate internal hydrators ([17134b2](https://github.com/longitude-one/spatial-types/commit/17134b26b09ec241de49c0a8de276d90f28d0b0e)), references [#57](https://github.com/longitude-one/spatial-types/issues/57)
* Improve coordinate validation and error handling in FactoryPoint and FromIndexedArrayFactory ([e99d061](https://github.com/longitude-one/spatial-types/commit/e99d06115c9561b43c00191190b83921f8c2c463))
* Refactor coordinate hydration logic in CoordinatesHydrator ([33b348f](https://github.com/longitude-one/spatial-types/commit/33b348f23d0190c531be08c6382c92502d520ba4))
* Refactor directories structure from psr-0 to  psr-4 ([573e7f5](https://github.com/longitude-one/spatial-types/commit/573e7f510a73b93caa4976fa12ed881eb3dbf818))
* Refactor spatial family references to use SpatialModelEnum ([13919c7](https://github.com/longitude-one/spatial-types/commit/13919c725ccbdb219a37841598461d79c7495c90))
* Refactor spatial types tests: remove deprecated tests and improve collection initialization ([80b3787](https://github.com/longitude-one/spatial-types/commit/80b37879506ad6654e77d6cc5b16e50507dee48a))
* Refactor spatial types to remove DateTimeInterface from the M coordinate definitions ([baf55d7](https://github.com/longitude-one/spatial-types/commit/baf55d792a3600399cfd8bf0bf48a98f436bede1))
* Refactor spatial types to use CoordinateDimensionEnum ([6ce79ca](https://github.com/longitude-one/spatial-types/commit/6ce79ca8c7d2050ffad5df6b80494abeac4d62de))
* Refactor spatial types to use GeometryTypeEnum ([e357007](https://github.com/longitude-one/spatial-types/commit/e357007682f514c785251bfa1f0eff6e10e50e7b))
* Remove dimension parameter from addPoint and addPoints methods ([1f884d8](https://github.com/longitude-one/spatial-types/commit/1f884d89b0fed2ba718fefe887585dfaba8ca58d))
* Remove old test ([847783e](https://github.com/longitude-one/spatial-types/commit/847783ec9cd0fa559a55d9deb5851bfc176f498b))
* Rename withLineString methods to withRing in Polygon and MultiPolygon interfaces; update related documentation and tests ([302cedd](https://github.com/longitude-one/spatial-types/commit/302cedd19a7c4b19e0591d477df41a5fcd7a3ef8))
* reorganize quality tools and update configuration files ([d5c0c75](https://github.com/longitude-one/spatial-types/commit/d5c0c751b463be42ac1637c0683e7c4275f13763))
* Simplify spatial factories ([72d57da](https://github.com/longitude-one/spatial-types/commit/72d57daa4e0f403db52c5093e13d2bf719caeea5))
* SpatialFamilyFactory no more use Trait ([4640a90](https://github.com/longitude-one/spatial-types/commit/4640a9087637de0cdc9767c929f61c26bb5438cb))
* **tests:** Refactor assertions in spatial tests to use self:: instead of static:: for consistency ([04227af](https://github.com/longitude-one/spatial-types/commit/04227af0550e8e9ab40c88fd36a27cc421ccfe80))
* **types:** relocate abstract spatial bases internally ([0002eec](https://github.com/longitude-one/spatial-types/commit/0002eecef0f5d29d74c8a6ab204e4ca2d80d85ca)), references [#57](https://github.com/longitude-one/spatial-types/issues/57)
* **types:** relocate boundary and collection helpers internally
  ([0421bc9](https://github.com/longitude-one/spatial-types/commit/0421bc97e9ddf187dde9d9d5ac7786a96cf11f00)),
  references [#57](https://github.com/longitude-one/spatial-types/issues/57)
* **types:** remove automatic functional validation ([58aeb2c](https://github.com/longitude-one/spatial-types/commit/58aeb2cc527832bbf73d2b3f181324a228215db4))
* **types:** remove geometric predicates ([5b47bdf](https://github.com/longitude-one/spatial-types/commit/5b47bdfa7ba35c52c8409548871198b04d6dc96b)), closes [#71](https://github.com/longitude-one/spatial-types/issues/71)
* **types:** remove isLine() geometric predicate ([6c6d230](https://github.com/longitude-one/spatial-types/commit/6c6d230c061724675c7c8711a72e47f4a563e016))
* update CI configuration, improve coverage reporting, and enhance quality tool commands ([892ab85](https://github.com/longitude-one/spatial-types/commit/892ab85838ab630e6c6258824e2671b674b0a789))
* Update diagnostic message formatting and improve exception handling ([0ee9489](https://github.com/longitude-one/spatial-types/commit/0ee94891ec4de7313b685658d9e8d6c4fa3d656e))

### 📚 Documentation — 1.0.0

* Add documentation on immutability of spatial values and their implications ([a4de6dc](https://github.com/longitude-one/spatial-types/commit/a4de6dc180efcfe05a66162addb994df659bbb16))
* add repository guidelines for AI agents ([81c26a7](https://github.com/longitude-one/spatial-types/commit/81c26a7e250637dbe8be2b0cb7c96b4d47c746a5))
* clarify internal class structure in documentation ([bc6345f](https://github.com/longitude-one/spatial-types/commit/bc6345f850444d6c98677f5a911a19a8ecdbd42b))
* clarify undefined status applies to instantiable types ([035a700](https://github.com/longitude-one/spatial-types/commit/035a700b3e27ae02bbd9f71b71144bba0a994365))
* Class hierarchy added. ([f8fabd9](https://github.com/longitude-one/spatial-types/commit/f8fabd9df48cd3af387fcfae5ebb1749bb51881f))
* Enhance PhpDoc comments ([181b7a4](https://github.com/longitude-one/spatial-types/commit/181b7a46f169b3e6d3660ea6168b0b08ebdc7cc5))
* establish the current representation conformance baseline ([#61](https://github.com/longitude-one/spatial-types/issues/61)) ([ce0c458](https://github.com/longitude-one/spatial-types/commit/ce0c458185fb65eea48f444fbf5266a9a4e1849a))
* Refactor documentation and improve clarity in spatial types ([9275b31](https://github.com/longitude-one/spatial-types/commit/9275b31b4e6eddeb8688b5f554faadb606bb81df))
* Removed doc now published on official website ([8195904](https://github.com/longitude-one/spatial-types/commit/81959043fdb95aca50843f5a736b9ecdb3590356))
* **types:** clarify immutable component and copy contracts ([681ee45](https://github.com/longitude-one/spatial-types/commit/681ee4509a4e37a2997561e552bec53d51e273eb))
* **types:** clarify surface indexing by variant ([04a02e3](https://github.com/longitude-one/spatial-types/commit/04a02e3f3ae9807e9ff7d1a7d53ec0a7399a6ed4))
* **types:** preserve the triangle JSON type label ([a7ab9bc](https://github.com/longitude-one/spatial-types/commit/a7ab9bc1d791dea47562153c83c3f7611e987f0a))
* update CONTRIBUTING.md and add README files for quality tools and tests ([142f588](https://github.com/longitude-one/spatial-types/commit/142f588490c99f42d235f9872980061b2ce51653))
* update README to clarify library purpose and improve documentation structure ([099bffc](https://github.com/longitude-one/spatial-types/commit/099bffc58c993868d937dc9ff26400a37a5b98bb))
* Validators ([e352252](https://github.com/longitude-one/spatial-types/commit/e352252560f50c3cbb461f7cf783e55a85a121c6))

### 🌳 Environmental Impact — 1.0.0

* **ci:** remove push paths-ignore from CI configuration and 8.1 test ([c06973a](https://github.com/longitude-one/spatial-types/commit/c06973a630c9c6fef3fbdfc2ddd1983ad9506ac6))

### 👷 CI/CD — 1.0.0

* Comment out composer.json validation step for RC version of geo-parser ([23b8df6](https://github.com/longitude-one/spatial-types/commit/23b8df66eca810845253e0c4c5bbf9a7d3fcd654))
* Enable coverage reporting with PCOV for PHP 8.5 ([34def5e](https://github.com/longitude-one/spatial-types/commit/34def5ee6bbce0c4c555a600fa47d0e1e7412b82))
* Replace PHP CI workflow with new configuration for PHP 8.4 and 8.5, removing outdated workflows ([53a362c](https://github.com/longitude-one/spatial-types/commit/53a362c5cdb2534a2d89fe36bfcd6889f7744c61))
* update CI configuration, add phpunit.ci.xml for coverage, and enhance documentation ([a1200b8](https://github.com/longitude-one/spatial-types/commit/a1200b80b47674cc3f8b609630ff5167d874a72a))
* Update launching ([a558860](https://github.com/longitude-one/spatial-types/commit/a558860b6cb1ea4093c3e43a0c3532bac337a4b0))
* Update PHP versions in workflow configurations ([9286778](https://github.com/longitude-one/spatial-types/commit/9286778ede59529503f0667e8a620bf64f7af87b))
* Update test commands in workflow configurations for consistency ([8fc332e](https://github.com/longitude-one/spatial-types/commit/8fc332e8c259236aabbe36734fdc01d376a2b81d))

### 🔧 Maintenance — 1.0.0

* add 'ext-dom' extension requirement for development ([0634758](https://github.com/longitude-one/spatial-types/commit/0634758a7481069df9956c3eaca45a79f5cb3151))
* Add missing newline at the beginning of multiple PHP files for consistency ([a4a9011](https://github.com/longitude-one/spatial-types/commit/a4a9011be9b08efd3832b20a4928e6fb2f7ea475))
* add newline at the beginning of coverage-check.php for formatting consistency ([5e4c10e](https://github.com/longitude-one/spatial-types/commit/5e4c10ef3d83598257b7c58ec9672d0950fb20b8))
* archive completed stories and exception cleanup documentation ([942c79a](https://github.com/longitude-one/spatial-types/commit/942c79a821d1e31f56e42a9dedc6654ea26df6b7))
* create Dimension2 subdirectory ([ad1bc00](https://github.com/longitude-one/spatial-types/commit/ad1bc0003b2e9c8e44a7ea51782a60deb1994e3f))
* Docker helpers are removed ([8b4d112](https://github.com/longitude-one/spatial-types/commit/8b4d11262b7d46e219d09b5989d1a69b27a4bd93))
* Enhance DimensionEnum ([1d6b354](https://github.com/longitude-one/spatial-types/commit/1d6b354ff390af18add346c3c7b914aca191358d))
* Enhance FamilyEnum ([1ccbeae](https://github.com/longitude-one/spatial-types/commit/1ccbeae06e88311acff78bd8ffa76a897a4f9af6))
* Enhance TypeEnum to use in SpatialType ([f63e0a8](https://github.com/longitude-one/spatial-types/commit/f63e0a8aeb3569164a1350d29c16c5268d416ef8))
* format markdown files for improved readability ([e0af9d0](https://github.com/longitude-one/spatial-types/commit/e0af9d0411443b6744cb66c656f3fd09d9fe2abe))
* GeoParser upgraded to 4.0.0.RC2 ([6573b3e](https://github.com/longitude-one/spatial-types/commit/6573b3e21ea699c780ca1eec8a919fba90e034dc))
* Init commit-and-tag-version ([daa9a0a](https://github.com/longitude-one/spatial-types/commit/daa9a0a53551cbf8932d34de8c3c9c44629c2eb1))
* Linting ([9da07a3](https://github.com/longitude-one/spatial-types/commit/9da07a3e86d2a5a8cc865f52195689ca50ab808b))
* **release:** 0.0.1-alpha.2 ([56557e3](https://github.com/longitude-one/spatial-types/commit/56557e3a5b70be2c71a5b3568d4959b8c5277f13))
* **release:** 0.0.1-alpha.3 ([fcf2d9b](https://github.com/longitude-one/spatial-types/commit/fcf2d9bbc99d26cd7879fc6ea7a369898cd60581))
* **release:** 0.0.1-alpha.4 ([ec7f880](https://github.com/longitude-one/spatial-types/commit/ec7f880f89b083d9cdf7423071cac129917ddda5))
* Remove deprecated factory classes and introduce factory adapters for improved spatial type handling ([cf496da](https://github.com/longitude-one/spatial-types/commit/cf496da23bafd6fa253b0add0ac00a9080227ae2))
* Remove non-used factories ([e806861](https://github.com/longitude-one/spatial-types/commit/e8068610e2018cc2714b1cfd631a66d6dc7624fb))
* update .gitattributes to improve export-ignore rules and maintain consistency ([3731243](https://github.com/longitude-one/spatial-types/commit/37312432ac7aa00778916312124e39b64555bfbe))
* update file headers to reflect project name and copyright information ([a511627](https://github.com/longitude-one/spatial-types/commit/a511627be790c0137ba9b60711cf8307520991d8))
* update README installation command to allow version range and add versioning context to configuration ([80167b6](https://github.com/longitude-one/spatial-types/commit/80167b676456fe2cc6e7bdc053628fc6cddcd2c9))
* update README versioning and documentation links in version updater script ([e240913](https://github.com/longitude-one/spatial-types/commit/e240913d61c5dafa94ece33264feeec5252006fe))
* update versioning configuration and add README version updater script ([1925e7f](https://github.com/longitude-one/spatial-types/commit/1925e7f95e4c4574d0995ff76e1ad451bc62b127))

### 📊​ Quality tools — 1.0.0

* Fix code with PHP-CS-Fixer ([63d5d4a](https://github.com/longitude-one/spatial-types/commit/63d5d4a810b3d12df9c0eeb1bd218fb22f27a7d7))
* Php-cs-fixer ([9e2ada3](https://github.com/longitude-one/spatial-types/commit/9e2ada311fcec116915d7ab54c56bf43367e1dd5))
* **PHP-CS-FIXER:** update PHP-CS-Fixer configuration ([4db7c17](https://github.com/longitude-one/spatial-types/commit/4db7c17bd8981d22a755449ad05d56070c52c96a))
* **PHP-Stan:** Update phpstan dependencies and clean up configuration files ([86de3a3](https://github.com/longitude-one/spatial-types/commit/86de3a3a87146e7cd957296c3bc9cf7318514e80))
* **PHPMD:** remove legacy PHPMD ruleset configuration file ([0eb8b53](https://github.com/longitude-one/spatial-types/commit/0eb8b5361d11704904d7715153c1d68cac687746))
* **PHPMD:** update PHP and PHPUnit migration rules to use auto configuration ([ab091dd](https://github.com/longitude-one/spatial-types/commit/ab091dd28ef29f7a8026c380425d95759a6b25cc))
* **PHPMD:** Update PHPMD ruleset configurations for improved code quality ([cb8ea52](https://github.com/longitude-one/spatial-types/commit/cb8ea5284ffc8eebe94bb090248892ee606d63b0))

### 📗​ PHPUnit tests — 1.0.0

* Add boundary and validation tests for spatial aggregates; implement contract tests for concrete spatial types ([f3f4718](https://github.com/longitude-one/spatial-types/commit/f3f471845bafabe82f4b57617547dc0925b03340))
* link immutable copy tests to issue 77 ([49bf248](https://github.com/longitude-one/spatial-types/commit/49bf2487af4b62afb5ae1d0ee31c35434e3f8f9f))
* preserve empty polygon members in multipolygons ([7fe023e](https://github.com/longitude-one/spatial-types/commit/7fe023ec92cd60cf5963fa1a54edc51205ec08eb))
* remove empty exception cleanup ([dc93105](https://github.com/longitude-one/spatial-types/commit/dc931052a5f641eb65fa8595d21de7c337cc7720))
* Remove obsolete factory test files and adapters for cleaner codebase ([dc2a76f](https://github.com/longitude-one/spatial-types/commit/dc2a76fcd461eacf0df04a23a4d81e8d47434979))
* remove obsolete predicate fixtures ([34c7c37](https://github.com/longitude-one/spatial-types/commit/34c7c3701fb61053e34c0fdddbac347dc65e7dc4))
* Update tests for FactoryPoint and FromIndexedArrayFactory to improve clarity and structure ([7925587](https://github.com/longitude-one/spatial-types/commit/79255872b1c8e4a5efc830fbe1ef5942d12d5851))
