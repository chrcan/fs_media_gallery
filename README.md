# (FS) Media Gallery

A FAL based media gallery for TYPO3. Show your assets from your local or remote storage as a gallery of albums.

## Features

- Create a new album from a folder in the file module with only ONE button click
- Manage your albums from within the file module
- Teaser plugin (show random asset from selected albums)
- Editor friendly
- Make a album from a static collection of files, a folder or selected by category (core file_collections)

## Requirements

- TYPO3 13.4 LTS

## Quick install notes

- Install the extension via Extension Manager or Composer `composer require minifranske/fs-media-gallery:^5.0`
- Add the static template "Media Gallery" (optionally also "Media Gallery Theme 'Bootstrap3'")
- Create a folder page for your albums and set "Contains Plugin" to "MediaGalleries"
- Go to the file module and open the folder you want to turn into an album
  - Click on "Turn into album" in the context menu or in the top toolbar
  - Save your new album
- Add one of the Media Gallery content elements to a page: "Nested List", "Flat List", "Show Album",
  "Show Album By Config" or "Random media asset"
- In the plugin settings, set the "Record Storage Page" to the folder with your albums
- Open the frontend and admire your album :)

## Upgrading from an older version

Run the upgrade wizard 'Migrate "MiniFranske FsMediaGallery" plugins to content elements' in the Install Tool.

## Known issues

- After installing fs_media_gallery the ordering of my exiting sys_file_collections changed

  - This is because fs_media_gallery enables manual sorting of sys_file_collections this is something we need to make the albums manageable.

- I inserted a Media Gallery content element but I see no images in FE

  - Did you set the "Record Storage Page" of the plugin to the "StoragePage" with your albums?

- The images shown in the lightbox don't have the max size but are resized to max 1400px \* 1400px
  - These limits are set in the typoscript template of the extension and are there to prevent that to big images are used in FE. These max values can be overruled by setting your own values in your typoscript template.
    plugin.tx_fsmediagallery.settings.image.lightbox.maxWidth
    plugin.tx_fsmediagallery.settings.image.lightbox.maxHeight

### Help support further development

I'm open for all PR's to improve and keeping this extension up-to-date
