module.exports = {
  stylesheet: ['report-style.css'],
  pdf_options: {
    format: 'A4',
    margin: {
      top: '20mm',
      bottom: '20mm',
      left: '15mm',
      right: '15mm'
    },
    displayHeaderFooter: true,
    headerTemplate: `<div style="font-size: 9px; width: 100%; text-align: center; color: #888;">Gym Management System Report</div>`,
    footerTemplate: `<div style="font-size: 9px; width: 100%; text-align: right; color: #888; padding-right: 20px;"><span class="pageNumber"></span> / <span class="totalPages"></span></div>`
  }
};
