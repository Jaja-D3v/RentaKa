# Media management

Landlord apartment images accept JPEG, PNG, and WebP uploads only. Each file is limited to 5 MB, must pass image MIME and dimension validation, and receives a generated UUID filename under its apartment unit path. A landlord may select a cover image or delete an image in their own workspace.

Public apartment photos are served through an application route only when the associated listing is published, moderated, and available. Landlords can preview their own draft images; other workspaces cannot. Image records are removed before their storage object is cleaned up only after database work completes, so failed replacements do not overwrite existing files.

Maintenance attachments use the private disk and never share the public apartment-media route.
