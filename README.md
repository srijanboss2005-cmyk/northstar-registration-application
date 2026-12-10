# Northstar registration application

A responsive PHP application form with client-side browser validation, server-side validation, and a printable application summary. Submitted details are rendered in the response only; this demo does not store them or send them to an admissions service.

## Run locally

Requires PHP 8.1 or later:

```sh
php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000>.

## Deploy to Render

1. Push this project to a GitHub repository.
2. In Render, choose **New → Blueprint**, then connect the repository containing `render.yaml`.
3. Review and create the `northstar-registration` web service. Render builds the included Dockerfile and supplies the public service URL when deployment finishes.

The included free plan is suitable for a demonstration. Before using this for real applications, add secure persistent storage, a privacy notice and retention policy, and suitable abuse protection; do not collect real applicant data with this demo as-is.
