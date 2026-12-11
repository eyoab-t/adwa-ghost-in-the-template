# Ghost in the Template

**Category:** web · **Difficulty:** Medium · **Points:** 300

The Ministry of Records portal still runs its 2011-era PHP "records engine".
Yesterday at 03:12 it served pages nobody wrote. The visitor profile is stored
in the old `mpr_prefs` cookie, and the legacy helper classes are still loaded.

## Service

Local:

```sh
docker compose up -d
# http://localhost:8086
```

The Adwa platform exposes container port **8080**. The flag is dynamic and is
injected by the platform at runtime.

## Source

The public source view is:

```text
/?view=source
```

It includes `index.php` and the helper classes in `records_classes.php`. The
source tree is also in this repository under `src/`.

## Local test flag

The compose file contains a local test value:

```text
AdwaCTF{local_test_flag}
```

That is **not** the event flag. The platform injects a unique
`AdwaCTF{ghost_in_the_template_<16-hex-hmac>}` value per player.

## Flag

Submit the dynamic flag returned by the service when the challenge is solved.
