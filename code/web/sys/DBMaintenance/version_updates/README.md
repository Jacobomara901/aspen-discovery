# Version updates

Database updates for a release live in one of two layouts:

- `<version>.php` — legacy format. A single file defining `getUpdates<version>()`
  (dots replaced with underscores) that returns an array of updates keyed by
  update name.
- `<version>/` — directory format. One file per piece of work, conventionally
  named after its ticket (e.g. `DIS-2788.php`). The filename does not affect
  loading; the file returns one or more updates keyed by update name:

  ```php
  <?php
  return [
      'update_name' => [
          'title' => '',
          'description' => '',
          'continueOnError' => false,
          'sql' => [
              '',
          ],
      ],
  ];
  ```

New versions use the directory format. Update keys must be unique across all
versions. Within a version directory, files load in filename order.
