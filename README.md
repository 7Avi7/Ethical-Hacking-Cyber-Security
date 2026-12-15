# Ethical Hacking & Cyber Security

**[Avilash Bhowmik](https://github.com/7Avi7)** · MSc Cyber Security student at Robert Gordon University, Aberdeen

In my training lab, I compared Windows network settings, checked why two MySQL queries returned different table counts and followed a guestbook entry from the form to the page. The screenshots follow the order of my original notes.

[Network](#06-local-network)  ·  [Linux](#07-linux-and-account-settings)  ·  [Windows](#08-windows-security)  ·  [Browser](#09-browser-observations)  ·  [Web pages](#11-web-application-pages)  
[Image upload](#12-image-upload)  ·  [MySQL](#13-mysql-table-counts)  ·  [Guestbook](#14-guestbook-and-browser-messages)  ·  [Workspace](#15-lab-workspace)  ·  [Report](#reference-report)  ·  [Study notes](#study-notes)

## 06. Local network

**01 · Reading the Windows ARP table**　*Note 1 · Image 2*  
The highlighted row pairs a local IP address with the physical address that Windows has cached for it.

![Windows ARP table with one dynamic entry highlighted.](./lab-screenshots/m06-d14-02.png)

**02 · Identifying the interface**　*Note 2 · Image 1*  
The highlighted address above the table identifies the interface that owns these entries.

![Command Prompt with the interface address selected above a list of dynamic and static entries.](./lab-screenshots/m06-d15-01.png)

**03 · Comparing two snapshots**　*Note 2 · Image 5*  
The same IP address appears with a different physical address in the second snapshot. These two tables alone cannot explain why it changed.

![Two snapshots of the Windows ARP cache with a changed value highlighted in the second.](./lab-screenshots/m06-d15-05.png)

**04 · Checking the VM configuration**　*Note 3 · Image 4*  
I used the Ethernet adapter details to tell the guest’s IPv4 address, subnet mask and default gateway apart.

![Windows Ethernet settings in the lab VM with the guest IPv4 address selected.](./lab-screenshots/m06-d16-04.png)

**05 · Finding the gateway again**　*Note 4 · Image 6*  
The default gateway in the upper output appears in the first dynamic row below it.

![Red arrows connect the gateway address with its corresponding ARP entry.](./lab-screenshots/m06-d17-06.png)

**06 · Comparing entries over time**　*Note 6 · Image 1*  
The two readings differ for the gateway while the static entries stay the same.

![Two sets of cached addresses with a row selected in the lower table.](./lab-screenshots/m06-d19-01.png)

**07 · Checking the same row in both tables**　*Note 6 · Image 3*  
The red boxes keep the IP address fixed so the change in the physical address is easy to see.

![Two red outlines mark the same IP address in consecutive readings.](./lab-screenshots/m06-d19-03.png)

**08 · Starting the local web service**　*Note 8 · Image 1*  
The terminal returns to the prompt. I checked the result separately in a browser.

![A terminal shows the Apache service starting and the prompt returning.](./lab-screenshots/m06-d21-01.png)

**09 · Viewing the default page**　*Note 8 · Image 3*  
Firefox displays the Apache2 Debian default page at the lab address.

![Apache2 Debian default page open in Firefox with the “It works!” banner.](./lab-screenshots/m06-d21-03.png)

**10 · Reading a browser dialog**　*Note 9 · Image 3*  
I saved this browser message during a local exercise. It does not establish a security issue on the public website named in the window.

![A browser dialog with a short test message and an annotated OK button.](./lab-screenshots/m06-d22-03.png)

**11 · Recording a baseline**　*Note 10 · Image 1*  
This capture separates two dynamic entries from the static addresses listed below them.

![Windows address table with Internet Address, Physical Address and Type columns.](./lab-screenshots/m06-d23-01.png)

**12 · Revisiting the same interface**　*Note 10 · Image 7*  
The later table contains one more dynamic row. I compare the addresses as well as the row count.

![A second view of the same lab interface with three dynamic entries.](./lab-screenshots/m06-d23-07.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → Linux](#07-linux-and-account-settings)

## 07. Linux and account settings

**13 · Account identity**　*Note 1 · Image 4*  
The user and group IDs describe the account active in the lab terminal.

![Linux output showing user ID, group ID and group membership.](./lab-screenshots/m07-d24-04.png)

**14 · Working directory**　*Note 1 · Image 5*  
The terminal places this session in the root user’s home directory.

![Terminal displaying the working directory as /root.](./lab-screenshots/m07-d24-05.png)

**15 · Directory contents**　*Note 1 · Image 6*  
The listing shows three visible entries in that directory.

![Linux terminal listing a desktop folder, a script and a log file.](./lab-screenshots/m07-d24-06.png)

**16 · System details**　*Note 1 · Image 7*  
I recorded the kernel version and architecture alongside the session details.

![System information from the Linux training VM.](./lab-screenshots/m07-d24-07.png)

**17 · Account setup**　*Note 4 · Image 1*  
The installer shows a password strength indicator and confirms that the two masked fields match.

![Account details screen in the Rapid7 installer with both password fields hidden by the application.](./lab-screenshots/m07-d27-01.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → Windows](#08-windows-security)

## 08. Windows security

**18 · Connection direction**　*Note 1 · Image 1*  
This diagram from my study material distinguishes two possible directions for a connection between hosts.

![Course illustration with two computers and two connector orientations.](./lab-screenshots/m08-d28-01.jpg)

**19 · A second browser view**　*Note 4 · Image 15*  
Chrome on Windows displays the same Apache welcome page I saw in Firefox in module 06.

![Windows desktop with the Apache2 Debian default page open in Chrome.](./lab-screenshots/m08-d31-15.png)

**20 · A protection warning**　*Note 4 · Image 17*  
Windows Security flags real-time protection as off in this lab capture. The warning is the key detail I would flag in a device review.

![Windows Security displays a red warning about real-time protection.](./lab-screenshots/m08-d31-17.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → Browser](#09-browser-observations)

## 09. Browser observations

**21 · Service status and browser output**　*Note 6 · Image 9*  
Another lab note records the terminal returning to the prompt after a service start request.

![Local Apache service command and the resulting terminal prompt.](./lab-screenshots/m09-d37-09.png)

**22 · A blank browser window**　*Note 6 · Image 10*  
Chrome shows a local address and a blank page. The screenshot alone cannot tell me what response the server sent.

![Chrome on a Windows virtual desktop showing a blank page at a local address.](./lab-screenshots/m09-d37-10.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → Web pages](#11-web-application-pages)

## 11. Web application pages

**23 · The application home page**　*Notes 5–6 · Image 5*  
The Mutillidae header identifies the application version and shows that no user is signed in.

![Mutillidae home page in the local training environment.](./lab-screenshots/m11-d45-05.png)

**24 · Two addresses for the home page**　*Notes 5–6 · Image 7*  
The highlighted address ends in index.php. The page heading and navigation match the previous view.

![Mutillidae home page with the filename in the browser address bar outlined in red.](./lab-screenshots/m11-d45-07.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → Image upload](#12-image-upload)

## 12. Image upload

**25 · The training environment**　*Notes 1–2 · Image 2*  
The DVWA welcome screen introduces the application and its warning about deployment.

![Damn Vulnerable Web Application welcome page and warning.](./lab-screenshots/m12-d46-02.png)

**26 · Before selecting a file**　*Notes 1–2 · Image 3*  
The upload form starts with an empty file field.

![Image upload form showing “No file selected”.](./lab-screenshots/m12-d46-03.png)

**27 · Upload confirmation**　*Notes 1–2 · Image 4*  
The response names Security.jpg. My original arrows mark the confirmation message.

![DVWA upload confirmation for Security.jpg with the response outlined in red.](./lab-screenshots/m12-d46-04.png)

**28 · Viewing the JPEG**　*Notes 1–2 · Image 5*  
Opening the image in its own tab confirms which picture the browser can display.

![Firefox displaying the watermarked stock image used as the sample JPEG.](./lab-screenshots/m12-d46-05.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → MySQL](#13-mysql-table-counts)

## 13. MySQL table counts

**29 · Seven databases**　*Note 1 · Image 6*  
I first counted the database names. Two of them, mysql and owasp10, explain the different results that follow.

![MySQL console listing seven databases.](./lab-screenshots/m13-d47-06.png)

**30 · The current database**　*Note 1 · Image 7*  
The prompt now names mysql as the active database.

![Database change confirmation and a MySQL prompt naming mysql.](./lab-screenshots/m13-d47-07.png)

**31 · Seventeen system tables**　*Note 1 · Image 8*  
The heading identifies mysql as the source of these 17 table names.

![Seventeen rows of table names under the Tables_in_mysql heading.](./lab-screenshots/m13-d47-08.png)

**32 · Six application tables**　*Note 1 · Image 9*  
The next heading names owasp10. Its six rows count tables, even though the prompt still shows mysql.

![Six table names under Tables_in_owasp10 with mysql in the prompt.](./lab-screenshots/m13-d47-09.png)

**33 · Checking the result again**　*Note 1 · Image 10*  
With owasp10 selected, the same six names appear. Both results describe the database structure and tell us nothing about how many records each table holds.

![The owasp10 prompt with the same six table names as in the previous image.](./lab-screenshots/m13-d47-10.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → Guestbook](#14-guestbook-and-browser-messages)

## 14. Guestbook and browser messages

**34 · Reading the current setting**　*Note 1 · Image 1*  
The status line says “high” while the dropdown shows “low”. I use the status line to identify the active setting in this capture.

![DVWA security page showing the current level and a separate dropdown selection.](./lab-screenshots/m14-d57-01.png)

**35 · Before submission**　*Note 2 · Image 2*  
I entered **Avi** and **This message is from Avi.** The earlier test comment is still visible below the form.

![Full guestbook form with the local VM address, Avi’s message and the original red arrows.](./lab-screenshots/m14-d58-02.png)

**36 · After submission**　*Note 2 · Image 3*  
My entry appears directly below the test comment, with the same name and punctuation.

![Two guestbook comments with an arrow pointing to the entry by Avi.](./lab-screenshots/m14-d58-03.png)

**37 · A separate browser message**　*Note 2 · Image 6*  
A later capture shows similar wording in a dialog over the welcome page. The first pair of images documents only the ordinary guestbook entry.

![Browser dialog reading “This message is from Avi” above the DVWA welcome screen.](./lab-screenshots/m14-d58-06.png)

**38 · The message field**　*Note 3 · Image 2*  
The field declares 50 columns, three rows and a maximum length of 500 characters.

![HTML for the message text area with its dimensions and length limit.](./lab-screenshots/m14-d59-02.png)

**39 · What the visitor sees**　*Note 3 · Image 6*  
The browser places a dialog above the form. The earlier image shows how a normal comment appears within the page itself.

![A dialog over the lab guestbook with the form visible in the background.](./lab-screenshots/m14-d59-06.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → Workspace](#15-lab-workspace)

## 15. Lab workspace

**40 · Desktop launcher**　*Notes 1–2 · Image 1*  
The desktop search result identifies the ZAP application.

![ZAP icon and application name in the desktop launcher.](./lab-screenshots/m15-d62-01.png)

**41 · Session storage**　*Notes 1–2 · Image 2*  
The opening dialog asks whether to save the current session.

![ZAP startup screen displaying its session storage choices.](./lab-screenshots/m15-d62-02.png)

**42 · Application context**　*Notes 1–2 · Image 4*  
The browser shows the same Mutillidae home page as module 11.

![Mutillidae welcome page in the browser with a local VM address.](./lab-screenshots/m15-d62-04.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Next → Report](#reference-report)

## Reference report

**43 · Source credit**　*Sample report · Image 1*  
The following figures come from the zSecurity sample report included with my study materials. All counts in this section belong to that example.

![zSecurity wordmark from the reference document.](./lab-screenshots/ref-d73-01.png)

**44 · Report structure**　*Sample report · Image 2*  
This overview connects the stages of the sample assessment to the final report.

![Flow diagram from the sample report with reporting at the bottom.](./lab-screenshots/ref-d73-02.png)

**45 · Distribution by severity**　*Sample report · Image 3*  
The example groups 24 findings into four categories. Ten are medium, eight low, five high and one critical.

![Pie chart of 24 sample findings grouped by severity.](./lab-screenshots/ref-d73-03.png)

**46 · Checking the totals**　*Sample report · Image 4*  
The bar chart makes the two largest categories easier to compare. Medium exceeds low by two findings.

![Bar chart showing 8 low, 10 medium, 5 high and 1 critical finding.](./lab-screenshots/ref-d73-04.png)

[↑ Top](#ethical-hacking--cyber-security)  ·  [Study notes](#study-notes)

## Study notes

[Wi-Fi security](./Securing%20your%20network%20from%20Hacker.docx) · [XSS prevention](./14%29%20Website%20Hacking%20-%20Cross%20Site%20Scripting%20%28XSS%29%20Vulnerabilities/4%29%20XSS_Prevention_English.docx)

These Word documents accompany the screenshots. The numbered folders follow my study sequence across 15 modules. The final report is a reference example from zSecurity.

[↑ Top](#ethical-hacking--cyber-security)
