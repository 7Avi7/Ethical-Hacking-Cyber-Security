# Ethical Hacking & Cyber Security

**[Avilash Bhowmik](https://github.com/7Avi7)** · MSc Cyber Security student at Robert Gordon University, Aberdeen

I use this notebook to document what I observe in a training lab and what the evidence can support. Across 15 modules, I record network settings, compare database results and explain web security concepts in English and Bengali.

**Start here** · [XSS prevention in English](./14%29%20Website%20Hacking%20-%20Cross%20Site%20Scripting%20%28XSS%29%20Vulnerabilities/4%29%20XSS_Prevention_English.docx) · [বাংলায় XSS প্রতিরোধ](./14%29%20Website%20Hacking%20-%20Cross%20Site%20Scripting%20%28XSS%29%20Vulnerabilities/XSS_Prevention_Bangla.docx) · [Wi-Fi security notes](./Securing%20your%20network%20from%20Hacker.docx)

## What the screenshots show

### One guestbook entry, two views

In the first screenshot, I entered **Avi** as the name and **“This message is from Avi.”** as the comment. In the next screenshot, my entry appears below the original test comment.

That pair of images shows how the page displayed an ordinary message. It leaves a separate question open. What if the writer wants the reader to see literal angle brackets? My bilingual prevention notes explain how to display a plain-text comment using `textContent`.

### Why one MySQL result shows 17 tables and another shows 6

The result headings explain the difference. One screenshot lists tables in the MySQL system database. The other lists tables in a training application database. Each count belongs to a different database, and neither tells us how many records a table contains.

## Guide to the notes

| Folders | Subject | Question I explored |
| --- | --- | --- |
| 01–04 | Wireless security | Which Wi-Fi settings need to be reviewed separately from the encryption mode? |
| 05–06 | Local networks | What can a device list establish about a network? |
| 07–10 | Systems and human factors | What evidence would help distinguish a familiar-looking message from a verified request? |
| 11–15 | Web applications | How do database queries and browser rendering handle user input differently? |

The numbered folders follow the sequence of my studies. Most annotated screenshots are embedded in Word documents. Download the relevant `.docx` file to view each image alongside its notes.

## Scope

This is a personal learning portfolio. The examples describe training environments. The sample report is included as reference material. Only practise on systems you own or have explicit permission to use.
