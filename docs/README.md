# Documentation

This folder ships with the project and is part of the repository.

| File | Description |
|---|---|
| [Ebukamgor-MedTech-Documentation.pdf](Ebukamgor-MedTech-Documentation.pdf) | Complete technical documentation (15 pages): architecture, data model, process flows, route reference, admin guide, installation, testing, deployment. |
| [documentation.html](documentation.html) | Source for the PDF. Regenerate with: `chromium --headless=new --no-sandbox --print-to-pdf=Ebukamgor-MedTech-Documentation.pdf --no-pdf-header-footer documentation.html` |
| [erd.svg](erd.svg) / [erd.png](erd.png) | Entity relationship diagram (7 application tables) |
| [flow-enquiry.svg](flow-enquiry.svg) / [flow-enquiry.png](flow-enquiry.png) | Visitor enquiry process flow |
| [flow-content.svg](flow-content.svg) / [flow-content.png](flow-content.png) | Administration and content publishing process flow |
| [flow-architecture.svg](flow-architecture.svg) / [flow-architecture.png](flow-architecture.png) | System architecture and request lifecycle |

The SVG files are the editable sources; the PNG files are rendered at 2x for embedding in
documents and the README. The PDF is the authoritative, client-facing document.
